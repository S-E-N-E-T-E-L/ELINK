<?php

namespace App\Services;

use App\Models\FraudFlag;
use App\Models\InviteLog;
use App\Models\DeviceFingerprint;
use App\Models\User;
use Illuminate\Support\Collection;

class ClusterDetector
{
    /**
     * Detect if user is creating abnormally dense referral clusters
     * Flags if creates 5+ referrals with same IP/device
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'ip_clusters' => [],
            'device_clusters' => [],
            'flag_created' => false,
        ];

        // Get all referrals created by this user
        $referrals = InviteLog::where('referrer_id', $user->id)
            ->where('status', 'completed')
            ->with('referred')
            ->get();

        if ($referrals->isEmpty()) {
            return $result;
        }

        // Analyze IP clustering
        $ipGroups = $referrals->groupBy('ip_address')->filter(function ($group) {
            return $group->count() >= 5;
        });

        foreach ($ipGroups as $ip => $group) {
            $result['ip_clusters'][] = [
                'ip' => $ip,
                'count' => $group->count(),
                'user_ids' => $group->pluck('referred_id')->toArray(),
            ];
            $result['is_suspicious'] = true;
        }

        // Analyze device fingerprint clustering
        $deviceGroups = $referrals->groupBy('device_fingerprint')->filter(function ($group) {
            return $group->count() >= 5;
        });

        foreach ($deviceGroups as $fingerprint => $group) {
            $result['device_clusters'][] = [
                'fingerprint' => $fingerprint,
                'count' => $group->count(),
                'user_ids' => $group->pluck('referred_id')->toArray(),
            ];
            $result['is_suspicious'] = true;
        }

        // If suspicious, create flag
        if ($result['is_suspicious']) {
            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'DENSE_CLUSTER')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'DENSE_CLUSTER',
                    'severity' => $this->calculateSeverity($result),
                    'description' => 'User creating abnormally dense referral clusters',
                    'metadata' => [
                        'ip_clusters' => $result['ip_clusters'],
                        'device_clusters' => $result['device_clusters'],
                        'total_suspicious_referrals' => $referrals->count(),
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
     * Calculate severity based on cluster density
     */
    private function calculateSeverity(array $result): string
    {
        $totalAnomalies = count($result['ip_clusters']) + count($result['device_clusters']);

        if ($totalAnomalies > 10) {
            return 'critical';
        } elseif ($totalAnomalies > 5) {
            return 'high';
        } elseif ($totalAnomalies > 2) {
            return 'medium';
        }
        return 'low';
    }

    /**
     * Get IP addresses with suspicious clustering
     */
    public function getSuspiciousIPs(User $user): array
    {
        return $this->detect($user)['ip_clusters'];
    }

    /**
     * Get device fingerprints with suspicious clustering
     */
    public function getSuspiciousDevices(User $user): array
    {
        return $this->detect($user)['device_clusters'];
    }

    /**
     * Check if user has abnormal clustering patterns
     */
    public function hasAbnormalClusters(User $user): bool
    {
        return $this->detect($user)['is_suspicious'];
    }

    /**
     * Get all unique IPs used in referrals
     */
    public function getUniqueIPs(User $user): Collection
    {
        return InviteLog::where('referrer_id', $user->id)
            ->where('status', 'completed')
            ->distinct()
            ->pluck('ip_address');
    }

    /**
     * Get all unique device fingerprints in referrals
     */
    public function getUniqueDevices(User $user): Collection
    {
        return InviteLog::where('referrer_id', $user->id)
            ->where('status', 'completed')
            ->distinct()
            ->pluck('device_fingerprint');
    }
}
