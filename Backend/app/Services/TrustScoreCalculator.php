<?php

namespace App\Services;

use App\Models\User;
use App\Models\UserTrustScore;
use App\Models\InviteLog;
use App\Models\FraudFlag;
use Carbon\Carbon;

class TrustScoreCalculator
{
    protected $velocityDetector;
    protected $circularDetector;
    protected $clusterDetector;
    protected $accountAnalyzer;
    protected $ipAnalyzer;
    protected $deviceAnalyzer;

    public function __construct(
        InviteVelocityDetector $velocityDetector,
        CircularReferralDetector $circularDetector,
        ClusterDetector $clusterDetector,
        AccountAgeAnalyzer $accountAnalyzer,
        IPAddressAnalyzer $ipAnalyzer,
        DeviceFingerprintAnalyzer $deviceAnalyzer
    ) {
        $this->velocityDetector = $velocityDetector;
        $this->circularDetector = $circularDetector;
        $this->clusterDetector = $clusterDetector;
        $this->accountAnalyzer = $accountAnalyzer;
        $this->ipAnalyzer = $ipAnalyzer;
        $this->deviceAnalyzer = $deviceAnalyzer;
    }

    /**
     * Calculate comprehensive trust score for a user
     * 
     * Score Range: 0-100
     * > 80: Trusted
     * 50-80: Normal
     * 30-50: Suspicious
     * < 30: High Risk
     */
    public function calculate(User $user): UserTrustScore
    {
        $score = 50; // Base score
        $penalties = [];
        $bonuses = [];

        // 1. Account Age Bonus (0-25 points)
        $ageBonus = $this->accountAnalyzer->getAccountAgeBonus($user);
        $bonuses['account_age'] = $ageBonus;
        $score += $ageBonus;

        // 2. Activity Bonus (0-20 points)
        $activityBonus = $this->calculateActivityBonus($user);
        $bonuses['activity'] = $activityBonus;
        $score += $activityBonus;

        // 3. Invite Velocity Penalty (0-25 points)
        $velocityPenalty = $this->calculateVelocityPenalty($user);
        $penalties['invite_velocity'] = $velocityPenalty;
        $score -= $velocityPenalty;

        // 4. Cluster Risk Penalty (0-20 points)
        $clusterPenalty = $this->calculateClusterPenalty($user);
        $penalties['cluster_risk'] = $clusterPenalty;
        $score -= $clusterPenalty;

        // 5. Sybil Pattern Penalty (0-30 points)
        $sybilPenalty = $this->calculateSybilPenalty($user);
        $penalties['sybil_pattern'] = $sybilPenalty;
        $score -= $sybilPenalty;

        // 6. IP Address Penalty (0-15 points)
        $ipPenalty = $this->calculateIPPenalty($user);
        $penalties['ip_address'] = $ipPenalty;
        $score -= $ipPenalty;

        // 7. Device Fingerprint Penalty (0-15 points)
        $devicePenalty = $this->calculateDevicePenalty($user);
        $penalties['device_fingerprint'] = $devicePenalty;
        $score -= $devicePenalty;

        // Clamp score to 0-100 range
        $finalScore = max(0, min(100, $score));

        // Determine status
        $status = $this->determineStatus($finalScore);

        // Collect risk flags
        $riskFlags = $this->collectRiskFlags($user);

        // Find or create trust score record
        $trustScore = UserTrustScore::firstOrCreate(
            ['user_id' => $user->id],
            [
                'score' => $finalScore,
                'status' => $status,
                'risk_flags' => $riskFlags,
                'last_calculated_at' => now(),
            ]
        );

        // Update the record
        $trustScore->update([
            'score' => $finalScore,
            'status' => $status,
            'account_age_bonus' => $bonuses['account_age'],
            'activity_bonus' => $bonuses['activity'],
            'invite_velocity_penalty' => $penalties['invite_velocity'],
            'cluster_risk_penalty' => $penalties['cluster_risk'],
            'sybil_pattern_penalty' => $penalties['sybil_pattern'],
            'risk_flags' => $riskFlags,
            'fraud_indicators' => [
                'velocity_check' => $this->velocityDetector->detect($user)['is_suspicious'],
                'circular_check' => $this->circularDetector->detect($user)['is_suspicious'],
                'cluster_check' => $this->clusterDetector->detect($user)['is_suspicious'],
                'account_age_check' => $this->accountAnalyzer->detect($user)['is_suspicious'],
                'ip_check' => $this->ipAnalyzer->detect($user)['is_suspicious'],
                'device_check' => $this->deviceAnalyzer->detect($user)['is_suspicious'],
            ],
            'last_calculated_at' => now(),
        ]);

        return $trustScore;
    }

    /**
     * Calculate activity bonus (0-20 points)
     */
    private function calculateActivityBonus(User $user): float
    {
        $activity = $user->activity_score ?? $this->accountAnalyzer->calculateActivityScore($user);
        
        // Convert activity score (0-100) to bonus (0-20)
        return ($activity / 100) * 20;
    }

    /**
     * Calculate invite velocity penalty (0-25 points)
     */
    private function calculateVelocityPenalty(User $user): float
    {
        $velocity = $this->velocityDetector->getVelocityInWindow($user, 5);

        if ($velocity <= 2) {
            return 0; // Normal velocity
        } elseif ($velocity <= 5) {
            return 3; // Slightly elevated
        } elseif ($velocity <= 10) {
            return 10; // Concerning
        } else {
            return min(($velocity - 10) * 1.5, 25); // High velocity, capped at 25
        }
    }

    /**
     * Calculate cluster risk penalty (0-20 points)
     */
    private function calculateClusterPenalty(User $user): float
    {
        $clusterData = $this->clusterDetector->detect($user);

        if (!$clusterData['is_suspicious']) {
            return 0;
        }

        $totalClusters = count($clusterData['ip_clusters']) + count($clusterData['device_clusters']);

        if ($totalClusters <= 1) {
            return 5;
        } elseif ($totalClusters <= 3) {
            return 10;
        } elseif ($totalClusters <= 5) {
            return 15;
        } else {
            return 20; // Max penalty
        }
    }

    /**
     * Calculate sybil pattern penalty (0-30 points)
     */
    private function calculateSybilPenalty(User $user): float
    {
        $circularData = $this->circularDetector->detect($user);

        if (!$circularData['is_suspicious']) {
            return 0;
        }

        $cycleCount = count($circularData['cycles_found']);

        if ($cycleCount === 1) {
            return 15; // One cycle detected
        } elseif ($cycleCount <= 3) {
            return 20; // Multiple cycles
        } else {
            return 30; // Extensive circular referral network
        }
    }

    /**
     * Calculate IP address penalty (0-15 points)
     */
    private function calculateIPPenalty(User $user): float
    {
        $ipData = $this->ipAnalyzer->detect($user);

        if (!$ipData['is_suspicious']) {
            return 0;
        }

        $accountCount = $ipData['accounts_from_same_ip'];

        if ($accountCount <= 5) {
            return 5;
        } elseif ($accountCount <= 10) {
            return 10;
        } else {
            return 15; // Max penalty
        }
    }

    /**
     * Calculate device fingerprint penalty (0-15 points)
     */
    private function calculateDevicePenalty(User $user): float
    {
        $deviceData = $this->deviceAnalyzer->detect($user);

        if (!$deviceData['is_suspicious']) {
            return 0;
        }

        $accountCount = $deviceData['accounts_from_same_device'];

        if ($accountCount <= 5) {
            return 5;
        } elseif ($accountCount <= 10) {
            return 10;
        } else {
            return 15; // Max penalty
        }
    }

    /**
     * Determine trust status from score
     */
    private function determineStatus(float $score): string
    {
        if ($score > 80) {
            return 'trusted';
        } elseif ($score >= 50) {
            return 'normal';
        } elseif ($score >= 30) {
            return 'suspicious';
        } else {
            return 'high_risk';
        }
    }

    /**
     * Collect all active fraud flags for user
     */
    private function collectRiskFlags(User $user): array
    {
        $flags = FraudFlag::where('user_id', $user->id)
            ->where('status', 'active')
            ->pluck('flag_type')
            ->toArray();

        return array_values($flags);
    }

    /**
     * Get trust score for user
     */
    public function getScore(User $user): UserTrustScore
    {
        $score = UserTrustScore::where('user_id', $user->id)->first();

        // If score hasn't been calculated or is stale (>24 hours), recalculate
        if (!$score || $score->last_calculated_at->diffInHours(now()) > 24) {
            return $this->calculate($user);
        }

        return $score;
    }

    /**
     * Bulk calculate trust scores (for background jobs)
     */
    public function bulkCalculate(array $userIds = null, int $chunkSize = 100): int
    {
        $query = User::query();

        if ($userIds) {
            $query->whereIn('id', $userIds);
        }

        $calculated = 0;

        $query->chunk($chunkSize, function ($users) use (&$calculated) {
            foreach ($users as $user) {
                $this->calculate($user);
                $calculated++;
            }
        });

        return $calculated;
    }

    /**
     * Get high-risk users
     */
    public function getHighRiskUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereHas('trustScore', function ($q) {
            $q->where('status', 'high_risk');
        })->get();
    }

    /**
     * Get suspicious users
     */
    public function getSuspiciousUsers(): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereHas('trustScore', function ($q) {
            $q->whereIn('status', ['suspicious', 'high_risk']);
        })->get();
    }

    /**
     * Get users that need recalculation (stale scores)
     */
    public function getUsersNeedingRecalculation(int $staleHours = 24): \Illuminate\Database\Eloquent\Collection
    {
        return User::whereHas('trustScore', function ($q) use ($staleHours) {
            $q->where('last_calculated_at', '<', now()->subHours($staleHours));
        })->get();
    }
}
