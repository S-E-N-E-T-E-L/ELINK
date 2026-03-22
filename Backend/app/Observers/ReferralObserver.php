<?php

namespace App\Observers;

use App\Models\Referral;
use App\Models\User;
use App\Models\InviteLog;
use App\Services\TrustService;
use App\Services\RewardService;
use App\Services\TrustScoreCalculator;
use App\Services\InviteVelocityDetector;
use Illuminate\Support\Facades\Request;
use Carbon\Carbon;

class ReferralObserver
{
    protected TrustService $trustService;
    protected RewardService $rewardService;
    protected TrustScoreCalculator $trustCalculator;
    protected InviteVelocityDetector $velocityDetector;

    public function __construct(
        TrustService $trustService,
        RewardService $rewardService,
        TrustScoreCalculator $trustCalculator,
        InviteVelocityDetector $velocityDetector
    ) {
        $this->trustService = $trustService;
        $this->rewardService = $rewardService;
        $this->trustCalculator = $trustCalculator;
        $this->velocityDetector = $velocityDetector;
    }

    /**
     * Handle the Referral "created" event.
     */
    public function created(Referral $referral): void
    {
        // Log the referral as an invite in the new anti-sybil system
        InviteLog::create([
            'referrer_id' => $referral->referrer_id,
            'referred_id' => $referral->referred_id,
            'invite_code' => $referral->referral_code ?? '',
            'ip_address' => Request::ip(),
            'user_agent' => Request::header('User-Agent'),
            'device_fingerprint' => $this->generateDeviceFingerprint(),
            'status' => 'completed',
            'completed_at' => now(),
        ]);

        // Update last invite time
        $referrer = $referral->referrer;
        if ($referrer) {
            $referrer->update([
                'last_invite_at' => now(),
                'invite_count' => $referrer->referrals()->count(),
            ]);

            if ($referrer->trustScore) {
                $referrer->trustScore->update(['last_invite_at' => now()]);
            }
        }

        // Check for suspicious activity and update trust scores
        $this->validateAndUpdateTrust($referral);

        // Generate rewards for the referrer
        $this->rewardService->generateRewardsForReferral(
            $referral->referrer,
            $referral->referred
        );

        // Check for milestone bonus
        $this->rewardService->checkAndGenerateMilestoneBonus($referral->referrer);
    }

    /**
     * Validate referral and update trust scores
     */
    private function validateAndUpdateTrust(Referral $referral): void
    {
        $referrer = $referral->referrer;
        
        // Check for suspicious patterns using legacy service
        $suspiciousCheck = $this->trustService->checkSuspiciousActivity($referrer);

        if ($suspiciousCheck['is_suspicious']) {
            // Mark recent referrals as suspicious
            $this->trustService->flagUserForSuspicion(
                $referrer,
                $suspiciousCheck['warnings']
            );
        } else {
            // Update trust score normally
            $this->trustService->updateTrustScore($referrer);
        }

        // Run new anti-sybil velocity detection
        $this->velocityDetector->detect($referrer);

        // Recalculate comprehensive trust score
        $this->trustCalculator->calculate($referrer);

        // Update referred user's trust score
        $referred = $referral->referred;
        if ($referred && $referred->trustScore) {
            $this->trustService->updateTrustScore($referred);
        }

        // Also calculate new-style trust score for referred user
        $this->trustCalculator->calculate($referred);
    }

    /**
     * Handle the Referral "updated" event.
     */
    public function updated(Referral $referral): void
    {
        // Update corresponding invite log
        InviteLog::where('referrer_id', $referral->referrer_id)
            ->where('referred_id', $referral->referred_id)
            ->latest()
            ->first()
            ?->update(['status' => $referral->status]);

        // Recalculate trust scores if referral status changes
        if ($referral->isDirty('is_suspicious')) {
            $this->trustService->updateTrustScore($referral->referrer);
            $this->trustCalculator->calculate($referral->referrer);
        }
    }

    /**
     * Handle the Referral "deleted" event.
     */
    public function deleted(Referral $referral): void
    {
        // Delete corresponding invite logs
        InviteLog::where('referrer_id', $referral->referrer_id)
            ->where('referred_id', $referral->referred_id)
            ->delete();

        // Update referrer's invite count
        if ($referral->referrer) {
            $referral->referrer->update([
                'invite_count' => $referral->referrer->referrals()->count(),
            ]);
            $this->trustCalculator->calculate($referral->referrer);
        }
    }

    /**
     * Generate a device fingerprint based on User-Agent and IP
     */
    private function generateDeviceFingerprint(): string
    {
        $ua = Request::header('User-Agent') ?? '';
        $ip = Request::ip() ?? '';
        return hash('sha256', $ua . '|' . $ip);
    }
}
