<?php

namespace App\Services;

use App\Models\FraudFlag;
use App\Models\User;
use Carbon\Carbon;

class AccountAgeAnalyzer
{
    /**
     * Detect new accounts with suspiciously high activity
     * Flags if account created <7 days ago with >5 successful referrals
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'account_age_days' => 0,
            'referral_count' => 0,
            'activity_score' => 0,
            'flag_created' => false,
        ];

        // Calculate account age in days
        $createdAt = $user->created_at instanceof Carbon ? $user->created_at : Carbon::parse($user->created_at);
        $accountAgeDays = now()->diffInDays($createdAt);
        $result['account_age_days'] = $accountAgeDays;

        // Get referral count
        $referralCount = $user->referrals()->count();
        $result['referral_count'] = $referralCount;

        // Calculate activity score (0-100)
        $result['activity_score'] = $this->calculateActivityScore($user);

        // Flag if: new account (<7 days) with high referral activity (>5 referrals)
        // OR extremely new (<3 days) with any referrals (>2)
        $isSuspicious = false;

        if ($accountAgeDays < 7 && $referralCount > 5) {
            $isSuspicious = true;
        } elseif ($accountAgeDays < 3 && $referralCount > 2) {
            $isSuspicious = true;
        }

        $result['is_suspicious'] = $isSuspicious;

        // Create flag if suspicious
        if ($isSuspicious) {
            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'LOW_ACCOUNT_AGE_HIGH_ACTIVITY')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'LOW_ACCOUNT_AGE_HIGH_ACTIVITY',
                    'severity' => $this->calculateSeverity($accountAgeDays, $referralCount),
                    'description' => "Brand new account ({$accountAgeDays} days old) with high referral activity ({$referralCount} referrals)",
                    'metadata' => [
                        'account_age_days' => $accountAgeDays,
                        'referral_count' => $referralCount,
                        'activity_score' => $result['activity_score'],
                        'activity_metrics' => $this->getActivityMetrics($user),
                        'detected_at' => now()->toIso8601String(),
                    ],
                    'status' => 'active',
                ]);

                $result['flag_created'] = true;
            }
        }

        return $result;
    }

    /**
     * Calculate account age bonus for trust score
     */
    public function getAccountAgeBonus(User $user): float
    {
        $createdAt = $user->created_at instanceof Carbon ? $user->created_at : Carbon::parse($user->created_at);
        $daysActive = max(1, now()->diffInDays($createdAt));

        // Formula: log(days) * 5, max 25 points
        return min(log($daysActive) * 5, 25);
    }

    /**
     * Calculate activity score based on user behavior
     */
    private function calculateActivityScore(User $user): int
    {
        $score = 0;

        // Account age factor (0-20 points)
        $createdAt = $user->created_at instanceof Carbon ? $user->created_at : Carbon::parse($user->created_at);
        $daysActive = now()->diffInDays($createdAt);
        $score += min(($daysActive / 30) * 20, 20);

        // Profile completeness (0-20 points)
        if ($user->email) $score += 5;
        if ($user->name) $score += 5;
        if (!empty($user->phone) || !empty($user->location)) $score += 10;

        // Referral activity (0-30 points)
        $referralCount = $user->referrals()->count();
        if ($referralCount <= 5) {
            $score += min($referralCount * 6, 30);
        } else {
            $score += 30;
        }

        // Activity regularity (0-30 points) - spread over time is good
        $lastActivityDays = 30;
        if ($user->last_invite_at) {
            $daysSinceActivity = now()->diffInDays(
                $user->last_invite_at instanceof Carbon ? $user->last_invite_at : Carbon::parse($user->last_invite_at)
            );
            $score += max(0, 30 - ($daysSinceActivity * 2));
        }

        return min($score, 100);
    }

    /**
     * Get detailed activity metrics
     */
    private function getActivityMetrics(User $user): array
    {
        $createdAt = $user->created_at instanceof Carbon ? $user->created_at : Carbon::parse($user->created_at);
        
        return [
            'days_since_creation' => now()->diffInDays($createdAt),
            'total_referrals' => $user->referrals()->count(),
            'completed_referrals' => $user->referrals()->where('status', 'completed')->count(),
            'profile_completeness' => $this->getProfileCompleteness($user),
            'last_activity' => $user->last_invite_at ? now()->diffInDays(
                $user->last_invite_at instanceof Carbon ? $user->last_invite_at : Carbon::parse($user->last_invite_at)
            ) . ' days ago' : 'No activity',
        ];
    }

    /**
     * Calculate profile completeness percentage
     */
    private function getProfileCompleteness(User $user): int
    {
        $completeness = 0;
        $totalFields = 5;

        if ($user->email) $completeness++;
        if ($user->name) $completeness++;
        if (!empty($user->phone)) $completeness++;
        if (!empty($user->location)) $completeness++;
        if (!empty($user->bio)) $completeness++;

        return (int)(($completeness / $totalFields) * 100);
    }

    /**
     * Check if account is suspiciously new
     */
    public function isAccountTooNew(User $user, int $daysThreshold = 7): bool
    {
        $createdAt = $user->created_at instanceof Carbon ? $user->created_at : Carbon::parse($user->created_at);
        return now()->diffInDays($createdAt) < $daysThreshold;
    }

    /**
     * Check if activity is abnormally high for account age
     */
    public function isActivityAbnormal(User $user): bool
    {
        return $this->detect($user)['is_suspicious'];
    }
}
