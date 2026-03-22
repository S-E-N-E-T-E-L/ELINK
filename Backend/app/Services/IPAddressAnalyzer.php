<?php

namespace App\Services;

use App\Models\FraudFlag;
use App\Models\User;
use Illuminate\Support\Collection;

class IPAddressAnalyzer
{
    /**
     * Detect multiple accounts from same IP address
     * Flags if 5+ accounts created from same IP
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'user_ip' => $user->ip_address,
            'accounts_from_same_ip' => 0,
            'other_user_ids' => [],
            'flag_created' => false,
        ];

        if (!$user->ip_address) {
            return $result;
        }

        // Find all users with same IP
        $otherUsers = User::where('ip_address', $user->ip_address)
            ->where('id', '!=', $user->id)
            ->get();

        $result['accounts_from_same_ip'] = $otherUsers->count() + 1; // +1 for the user itself
        $result['other_user_ids'] = $otherUsers->pluck('id')->toArray();

        // Flag if 5+ accounts from same IP
        if ($result['accounts_from_same_ip'] >= 5) {
            $result['is_suspicious'] = true;

            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'SAME_IP_CLUSTER')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'SAME_IP_CLUSTER',
                    'severity' => $this->calculateSeverity($result['accounts_from_same_ip']),
                    'description' => "{$result['accounts_from_same_ip']} accounts detected from same IP address",
                    'metadata' => [
                        'ip_address' => $user->ip_address,
                        'account_count' => $result['accounts_from_same_ip'],
                        'other_user_ids' => $result['other_user_ids'],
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
     * Calculate severity based on account count
     */
    private function calculateSeverity(int $accountCount): string
    {
        if ($accountCount > 20) {
            return 'critical';
        } elseif ($accountCount > 10) {
            return 'high';
        } elseif ($accountCount > 5) {
            return 'medium';
        }
        return 'low';
    }

    /**
     * Get all users with same IP as given user
     */
    public function getUsersFromSameIP(User $user): Collection
    {
        if (!$user->ip_address) {
            return collect();
        }

        return User::where('ip_address', $user->ip_address)
            ->where('id', '!=', $user->id)
            ->get();
    }

    /**
     * Get account count from IP
     */
    public function getAccountCountFromIP(string $ip): int
    {
        return User::where('ip_address', $ip)->count();
    }

    /**
     * Get all IPs with suspicious clustering (5+ accounts)
     */
    public function getSuspiciousIPs(): Collection
    {
        return User::selectRaw('ip_address, COUNT(*) as count')
            ->where('ip_address', '!=', null)
            ->groupBy('ip_address')
            ->havingRaw('COUNT(*) >= 5')
            ->pluck('ip_address');
    }

    /**
     * Check if user's IP is suspicious
     */
    public function isIPSuspicious(User $user): bool
    {
        return $this->detect($user)['is_suspicious'];
    }

    /**
     * Get IP reputation data
     */
    public function getIPReputationData(string $ip): array
    {
        $userCount = $this->getAccountCountFromIP($ip);
        $isSuspicious = $userCount >= 5;

        return [
            'ip' => $ip,
            'account_count' => $userCount,
            'is_suspicious' => $isSuspicious,
            'severity' => $this->calculateSeverityFromCount($userCount),
            'users' => User::where('ip_address', $ip)->pluck('id')->toArray(),
        ];
    }

    /**
     * Calculate severity from account count
     */
    private function calculateSeverityFromCount(int $count): string
    {
        if ($count > 20) return 'critical';
        elseif ($count > 10) return 'high';
        elseif ($count > 5) return 'medium';
        return 'low';
    }

    /**
     * Check if IP belongs to known data center / VPN
     */
    public function isDataCenterIP(string $ip): bool
    {
        // This is a simplified check. In production, you would use a GeoIP database
        // or an API service like MaxMind, IPQualityScore, etc.
        
        // Common data center ranges (simplified - in production use comprehensive database)
        $datacenters = [
            // AWS, Azure, GCP ranges (simplified examples)
            // Add actual ranges in production
        ];

        foreach ($datacenters as $range) {
            if ($this->ipInRange($ip, $range)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Check if IP is in CIDR range
     */
    private function ipInRange(string $ip, string $range): bool
    {
        if (strpos($range, '/') === false) {
            return $ip === $range;
        }

        list($subnet, $bits) = explode('/', $range);
        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - $bits);
        $subnet &= $mask;
        return ($ip & $mask) === $subnet;
    }
}
