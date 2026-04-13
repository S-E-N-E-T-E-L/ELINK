<?php

namespace App\Services;

use App\Models\User;
use App\Models\Referral;
use App\Models\TrustScore;
use Carbon\Carbon;
use Illuminate\Support\Facades\Request;

class TrustService
{
    /**
     * Update trust score for a user
     */
    public function updateTrustScore(User $user): void
    {
        $trustScore = $user->trustScore;

        if (!$trustScore) {
            $trustScore = TrustScore::create(['user_id' => $user->id]);
        }

        // Calculate new score
        $newScore = $this->calculateScore($user);

        // Update counts
        $inviteCount = $user->referrals()->count();
        $validReferrals = $user->referrals()->where('is_suspicious', false)->count();

        $trustScore->update([
            'score' => $newScore,
            'invite_count' => $inviteCount,
            'valid_referrals' => $validReferrals,
        ]);
    }

    /**
     * Calculate trust score based on referral activity
     */
    public function calculateScore(User $user): int
    {
        $baseScore = 50;
        $inviteBonus = $user->referrals()->count() * 5;
        $suspiciousPenalty = 0;

        $trustScore = $user->trustScore;
        if ($trustScore && $trustScore->suspicious_count > 0) {
            $suspiciousPenalty = $trustScore->suspicious_count * 10;
        }

        // Cap score between 0-100
        return max(0, min(100, $baseScore + $inviteBonus - $suspiciousPenalty));
    }

    /**
     * Check for suspicious referral activity
     */
    public function checkSuspiciousActivity(User $referrer): array
    {
        $warnings = [];
        $isSuspicious = false;

        // Check 1: Excessive referrals in short time
        $recentReferrals = $referrer->referrals()
            ->where('created_at', '>=', Carbon::now()->subMinutes(10))
            ->count();

        if ($recentReferrals > 10) {
            $warnings[] = 'Excessive referrals in short time (more than 10 in 10 minutes)';
            $isSuspicious = true;
        }

        // Check 2: Multiple referrals from same IP
        $ipCounts = $referrer->referrals()
            ->whereNotNull('ip_address')
            ->groupBy('ip_address')
            ->selectRaw('ip_address, COUNT(*) as count')
            ->having('count', '>', 5)
            ->get();

        if ($ipCounts->count() > 0) {
            $warnings[] = 'Multiple referrals from same IP address detected';
            $isSuspicious = true;
        }

        // Check 3: Circular referrals
        if ($this->hasCircularReferral($referrer)) {
            $warnings[] = 'Circular referral pattern detected';
            $isSuspicious = true;
        }

        // Check 4: User agent abuse
        $userAgentCounts = $referrer->referrals()
            ->whereNotNull('user_agent')
            ->groupBy('user_agent')
            ->selectRaw('user_agent, COUNT(*) as count')
            ->having('count', '>', 8)
            ->get();

        if ($userAgentCounts->count() > 0) {
            $warnings[] = 'Multiple referrals from same device detected';
            $isSuspicious = true;
        }

        return [
            'is_suspicious' => $isSuspicious,
            'warnings' => $warnings,
            'warning_count' => count($warnings),
        ];
    }

    /**
     * Detect circular referrals
     */
    private function hasCircularReferral(User $user): bool
    {
        $visited = [];
        return $this->hasCircularPath($user->id, $visited);
    }

    /**
     * Recursively check for circular paths
     */
    private function hasCircularPath(int $userId, array &$visited): bool
    {
        if (in_array($userId, $visited)) {
            return true;
        }

        $visited[] = $userId;

        $referredUsers = User::where('referrer_id', $userId)->get();

        foreach ($referredUsers as $referredUser) {
            if ($this->hasCircularPath($referredUser->id, $visited)) {
                return true;
            }
        }

        array_pop($visited);
        return false;
    }

    /**
     * Flag user for suspicious activity
     */
    public function flagUserForSuspicion(User $user, array $reasons): void
    {
        $trustScore = $user->trustScore;

        if (!$trustScore) {
            $trustScore = TrustScore::create(['user_id' => $user->id]);
        }

        $suspiciousCount = $trustScore->suspicious_count + 1;
        $reasonsText = implode('; ', $reasons);

        $trustScore->update([
            'is_flagged' => true,
            'flags_reason' => $reasonsText,
            'suspicious_count' => $suspiciousCount,
            'score' => max(0, $trustScore->score - 20), // Penalty
        ]);

        // Mark referrals as suspicious
        Referral::where('referrer_id', $user->id)
            ->where('is_suspicious', false)
            ->update(['is_suspicious' => true]);
    }

    /**
     * Unflag a user if they correct their behavior
     */
    public function unflagUser(User $user): void
    {
        $trustScore = $user->trustScore;

        if ($trustScore) {
            $trustScore->update([
                'is_flagged' => false,
                'flags_reason' => null,
                'suspicious_count' => 0,
            ]);

            $this->updateTrustScore($user);
        }
    }

    /**
     * Get detailed analytics for a user
     */
    public function getAnalytics(User $user): array
    {
        $trustScore = $user->trustScore;
        
        // Create trust score if it doesn't exist
        if (!$trustScore) {
            $trustScore = TrustScore::create(['user_id' => $user->id]);
        }
        
        $referrals = $user->referrals()->with('referred')->get();

        return [
            'total_invites' => $referrals->count(),
            'valid_referrals' => $referrals->where('is_suspicious', false)->count(),
            'suspicious_referrals' => $referrals->where('is_suspicious', true)->count(),
            'trust_score' => $trustScore->score ?? 50,
            'trust_status' => $trustScore->getStatusBadge(),
            'trust_label' => $trustScore->getScoreLabel(),
            'is_flagged' => $trustScore->is_flagged ?? false,
            'flags_reason' => $trustScore->flags_reason,
            'referrals' => $referrals,
            'last_invite_at' => $trustScore->last_invite_at,
        ];
    }
}
