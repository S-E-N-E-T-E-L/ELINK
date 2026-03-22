<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserTrustScore;
use App\Models\FraudFlag;
use Illuminate\Support\Facades\Log;

/**
 * FraudActionHandler
 * 
 * Applies automated actions based on user trust scores and fraud indicators
 * - Blocks reward claims
 * - Disables referrals
 * - Suspends accounts
 * - Creates audit logs
 */
class FraudActionHandler
{
    /**
     * Apply automated actions based on calculated trust score
     */
    public function applyActionsBasedOnScore(User $user): array
    {
        $trustScore = UserTrustScore::where('user_id', $user->id)->first();

        if (!$trustScore) {
            return ['actions_applied' => 0, 'status' => 'no_score_found'];
        }

        $actions = [];

        // HIGH RISK (score < 30): Block all actions
        if ($trustScore->status === 'high_risk') {
            $actions = array_merge($actions, $this->handleHighRiskUser($user, $trustScore));
        }

        // SUSPICIOUS (score 30-50): Restrict rewards and limit referrals
        elseif ($trustScore->status === 'suspicious') {
            $actions = array_merge($actions, $this->handleSuspiciousUser($user, $trustScore));
        }

        // NORMAL (score 50-80): Monitor with no restrictions
        elseif ($trustScore->status === 'normal') {
            $actions = array_merge($actions, $this->handleNormalUser($user));
        }

        // TRUSTED (score > 80): No restrictions
        else {
            $actions = array_merge($actions, $this->handleTrustedUser($user));
        }

        return [
            'actions_applied' => count($actions),
            'actions' => $actions,
            'status' => $trustScore->status
        ];
    }

    /**
     * Handle HIGH RISK user (score < 30)
     * - Block reward claims
     * - Disable referrals
     * - Flag account
     * - Notify admin
     */
    private function handleHighRiskUser(User $user, UserTrustScore $trustScore): array
    {
        $actions = [];

        // Block reward claims
        if (!$user->is_flagged || $user->fraud_status !== 'blocked') {
            $user->update([
                'is_flagged' => true,
                'fraud_status' => 'blocked',
            ]);

            $actions[] = [
                'action' => 'block_rewards',
                'description' => 'Reward claims blocked for high-risk user',
                'timestamp' => now(),
            ];

            Log::warning("High-risk user {$user->id} flagged and blocked", [
                'email' => $user->email,
                'trust_score' => $trustScore->score,
            ]);
        }

        // Create or update flag if not already present
        $this->ensureFraudFlag($user, 'AUTO_BLOCKED_HIGH_RISK', 'critical');

        return $actions;
    }

    /**
     * Handle SUSPICIOUS user (score 30-50)
     * - Limit reward claims (pending review)
     * - Monitor referrals closely
     * - Add warning flag
     */
    private function handleSuspiciousUser(User $user, UserTrustScore $trustScore): array
    {
        $actions = [];

        // Flag account for manual review
        if (!$user->is_flagged) {
            $user->update([
                'is_flagged' => true,
                'fraud_status' => 'pending_review',
            ]);

            $actions[] = [
                'action' => 'pending_review',
                'description' => 'Account marked for manual review due to suspicious activity',
                'timestamp' => now(),
            ];

            Log::warning("Suspicious user {$user->id} flagged for review", [
                'email' => $user->email,
                'trust_score' => $trustScore->score,
            ]);
        }

        // Create warning flag
        $this->ensureFraudFlag($user, 'AUTO_FLAGGED_SUSPICIOUS', 'high');

        return $actions;
    }

    /**
     * Handle NORMAL user (score 50-80)
     * - No restrictions
     * - Standard monitoring
     */
    private function handleNormalUser(User $user): array
    {
        $actions = [];

        // Reset any previous fraud status if score has improved
        if ($user->fraud_status === 'pending_review' && !$user->is_suspended) {
            $user->update([
                'fraud_status' => 'normal',
            ]);

            $actions[] = [
                'action' => 'status_normalized',
                'description' => 'User status normalized back to normal',
                'timestamp' => now(),
            ];

            Log::info("Normal user {$user->id} status reset", ['email' => $user->email]);
        }

        return $actions;
    }

    /**
     * Handle TRUSTED user (score > 80)
     * - No restrictions
     * - Clear any flags if trust is high enough and time has passed
     */
    private function handleTrustedUser(User $user): array
    {
        $actions = [];

        // Optionally clear old flags for highly trusted users
        if ($user->fraud_status === 'flagged' || $user->fraud_status === 'pending_review') {
            $user->update([
                'fraud_status' => 'clean',
                'is_flagged' => false,
            ]);

            $actions[] = [
                'action' => 'flags_cleared',
                'description' => 'User gained high trust score, fraud flags cleared',
                'timestamp' => now(),
            ];

            Log::info("Trusted user {$user->id} flags cleared", ['email' => $user->email]);
        }

        return $actions;
    }

    /**
     * Ensure a fraud flag exists for user
     */
    private function ensureFraudFlag(User $user, string $flagType, string $severity): void
    {
        $existing = FraudFlag::where('user_id', $user->id)
            ->where('flag_type', $flagType)
            ->where('status', 'active')
            ->first();

        if (!$existing) {
            FraudFlag::create([
                'user_id' => $user->id,
                'flag_type' => $flagType,
                'severity' => $severity,
                'description' => "Automatically flagged: {$flagType}",
                'metadata' => [
                    'auto_flagged' => true,
                    'flagged_at' => now()->toIso8601String(),
                ],
                'status' => 'active',
            ]);
        }
    }

    /**
     * Check if user can claim rewards based on trust status
     */
    public function canClaimReward(User $user): bool
    {
        // If flagged for fraud, cannot claim
        if ($user->fraud_status === 'blocked') {
            return false;
        }

        // If suspended, cannot claim
        if ($user->is_suspended) {
            return false;
        }

        // Check trust score
        $trustScore = UserTrustScore::where('user_id', $user->id)->first();

        if ($trustScore && $trustScore->status === 'high_risk') {
            return false;
        }

        return true;
    }

    /**
     * Check if user can make referrals
     */
    public function canMakeReferrals(User $user): bool
    {
        // If flagged as high-risk, cannot refer
        if ($user->fraud_status === 'blocked') {
            return false;
        }

        // If suspended, cannot refer
        if ($user->is_suspended) {
            return false;
        }

        // Check trust score - flag if extremely low
        $trustScore = UserTrustScore::where('user_id', $user->id)->first();

        if ($trustScore && $trustScore->status === 'high_risk') {
            return false;
        }

        return true;
    }

    /**
     * Suspend user account (admin action)
     */
    public function suspendUser(User $user, string $reason = 'Fraud detection'): bool
    {
        $user->update([
            'is_suspended' => true,
        ]);

        FraudFlag::create([
            'user_id' => $user->id,
            'flag_type' => 'ACCOUNT_SUSPENDED',
            'severity' => 'critical',
            'description' => $reason,
            'metadata' => [
                'suspended_at' => now()->toIso8601String(),
                'reason' => $reason,
            ],
            'status' => 'active',
        ]);

        Log::warning("User {$user->id} suspended: {$reason}", ['email' => $user->email]);

        return true;
    }

    /**
     * Whitelist user (admin action - clear fraud flag)
     */
    public function whitelistUser(User $user, string $reason = 'Manual whitelist'): bool
    {
        // Deactivate all fraud flags
        FraudFlag::where('user_id', $user->id)
            ->where('status', 'active')
            ->update(['status' => 'resolved']);

        // Reset user fraud status
        $user->update([
            'fraud_status' => 'clean',
            'is_flagged' => false,
        ]);

        Log::info("User {$user->id} whitelisted: {$reason}", ['email' => $user->email]);

        return true;
    }
}
