<?php

namespace App\Services;

use App\Models\User;
use App\Models\Reward;
use App\Models\Referral;

class RewardService
{
    protected $fraudHandler;

    public function __construct(FraudActionHandler $fraudHandler)
    {
        $this->fraudHandler = $fraudHandler;
    }

    /**
     * Generate rewards for valid referrals
     * Rule: Each valid referral = 2 reward points
     */
    public function generateRewardsForReferral(User $referrer, User $referredUser): bool
    {
        // ========== FRAUD CHECK ==========
        if (!$this->fraudHandler->canClaimReward($referrer)) {
            \Log::warning("Reward blocked for user {$referrer->id}: Fraud detection triggered", [
                'email' => $referrer->email,
                'reason' => 'Failed fraud action handler check',
            ]);
            return false;
        }

        // Check if referrer's trust score is valid (above 40)
        $trustScore = $referrer->userTrustScore;
        if (!$trustScore || $trustScore->score < 40) {
            $score = $trustScore?->score ?? 0;
            \Log::warning("Reward blocked for user {$referrer->id}: Low trust score {$score}", [
                'email' => $referrer->email,
            ]);
            return false;
        }

        // Check if referrer is flagged as suspicious
        if ($trustScore->status === 'high_risk' || $trustScore->status === 'suspicious') {
            \Log::warning("Reward blocked for user {$referrer->id}: Suspicious status {$trustScore->status}", [
                'email' => $referrer->email,
            ]);
            return false;
        }

        // Check if a reward was already generated for this referral
        $existingReward = Reward::where('user_id', $referrer->id)
            ->where('type', 'referral_reward')
            ->where('created_at', '>=', now()->subMinutes(5))
            ->exists();

        if ($existingReward) {
            return false;
        }

        $points = 2; // 2 points per valid referral

        // Add to wallet
        $wallet = $referrer->wallet;
        if (!$wallet) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => $referrer->id,
                'balance' => 0,
                'claimed' => 0,
            ]);
        }

        $wallet->addPoints($points, 'referral_reward');

        \Log::info("Reward generated for user {$referrer->id}: {$points} points for referral", [
            'email' => $referrer->email,
            'referred_user' => $referredUser->id,
        ]);

        return true;
    }

    /**
     * Generate milestone bonuses
     * Every 5 valid referrals = 10 bonus points
     */
    public function checkAndGenerateMilestoneBonus(User $user): bool
    {
        // ========== FRAUD CHECK ==========
        if (!$this->fraudHandler->canClaimReward($user)) {
            \Log::warning("Milestone bonus blocked for user {$user->id}: Fraud detection triggered", [
                'email' => $user->email,
            ]);
            return false;
        }

        $validReferrals = $user->referrals()
            ->where('is_suspicious', false)
            ->count();

        // Check if this is a milestone (5, 10, 15, etc.)
        if ($validReferrals % 5 !== 0 || $validReferrals === 0) {
            return false;
        }

        // Check if bonus already given for this milestone
        $bonusExist = Reward::where('user_id', $user->id)
            ->where('type', 'bonus_reward')
            ->where('reason', 'like', "%{$validReferrals}%")
            ->exists();

        if ($bonusExist) {
            return false;
        }

        $bonusPoints = 10;

        $wallet = $user->wallet;
        if (!$wallet) {
            $wallet = \App\Models\Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'claimed' => 0,
            ]);
        }

        $wallet->addPoints($bonusPoints, 'bonus_reward');

        $reward = Reward::create([
            'user_id' => $user->id,
            'points' => $bonusPoints,
            'type' => 'bonus_reward',
            'status' => 'approved',
            'reason' => "Milestone bonus - {$validReferrals} valid referrals",
        ]);

        $wallet->increment('balance', $bonusPoints);

        \Log::info("Milestone bonus generated for user {$user->id}: {$bonusPoints} points", [
            'email' => $user->email,
            'milestone' => $validReferrals,
        ]);

        return true;
    }

    /**
     * Check if user can claim rewards (fraud prevention)
     */
    public function canUserClaimRewards(User $user): bool
    {
        return $this->fraudHandler->canClaimReward($user);
    }

    /**
     * Get reward statistics for a user
     */
    public function getRewardStats(User $user): array
    {
        $wallet = $user->wallet;

        // Include fraud status in stats
        $canClaim = $this->canUserClaimRewards($user);

        if (!$wallet) {
            return [
                'total_earned' => 0,
                'claimed' => 0,
                'available' => 0,
                'pending' => 0,
                'total_referrals' => 0,
                'valid_referrals' => 0,
                'can_claim' => $canClaim,
                'claim_blocked_reason' => $canClaim ? null : 'User account flagged for fraud detection',
            ];
        }

        return [
            'total_earned' => $wallet->balance,
            'claimed' => $wallet->claimed,
            'available' => $wallet->getAvailableBalance(),
            'pending' => $user->rewards()
                ->where('status', 'pending')
                ->sum('points'),
            'total_referrals' => $user->referrals()->count(),
            'valid_referrals' => $user->referrals()
                ->where('is_suspicious', false)
                ->count(),
            'can_claim' => $canClaim,
            'claim_blocked_reason' => $canClaim ? null : 'User account flagged for fraud detection',
        ];
    }

    /**
     * Get detailed reward history
     */
    public function getRewardHistory(User $user, int $limit = 50): array
    {
        return $user->rewards()
            ->orderByDesc('created_at')
            ->limit($limit)
            ->get()
            ->map(fn($reward) => [
                'id' => $reward->id,
                'type' => $reward->getTypeLabel(),
                'points' => $reward->points,
                'status' => $reward->getStatusBadge(),
                'reason' => $reward->reason,
                'date' => $reward->created_at->format('M d, Y h:i A'),
                'timestamp' => $reward->created_at,
            ])
            ->toArray();
    }
}
