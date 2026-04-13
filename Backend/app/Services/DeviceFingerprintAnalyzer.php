<?php

namespace App\Services;

use App\Models\DeviceFingerprint;
use App\Models\FraudFlag;
use App\Models\User;
use Illuminate\Support\Collection;

class DeviceFingerprintAnalyzer
{
    /**
     * Detect multiple accounts from same device
     * Flags if 5+ accounts share same device fingerprint
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'device_fingerprint' => $user->device_fingerprint,
            'accounts_from_same_device' => 0,
            'other_user_ids' => [],
            'device_info' => [],
            'flag_created' => false,
        ];

        if (!$user->device_fingerprint) {
            return $result;
        }

        // Find all users with same device fingerprint
        $otherUsers = User::where('device_fingerprint', $user->device_fingerprint)
            ->where('id', '!=', $user->id)
            ->get();

        $result['accounts_from_same_device'] = $otherUsers->count() + 1; // +1 for the user itself
        $result['other_user_ids'] = $otherUsers->pluck('id')->toArray();

        // Get device info
        $deviceFingerprint = DeviceFingerprint::where('fingerprint_hash', $user->device_fingerprint)
            ->first();

        if ($deviceFingerprint) {
            $result['device_info'] = [
                'device_type' => $deviceFingerprint->device_type,
                'browser' => $deviceFingerprint->browser,
                'os' => $deviceFingerprint->os,
                'user_agent' => $deviceFingerprint->user_agent,
            ];
        }

        // Flag if 5+ accounts from same device
        if ($result['accounts_from_same_device'] >= 5) {
            $result['is_suspicious'] = true;

            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'SAME_DEVICE_FINGERPRINT')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'SAME_DEVICE_FINGERPRINT',
                    'severity' => $this->calculateSeverity($result['accounts_from_same_device']),
                    'description' => "{$result['accounts_from_same_device']} accounts detected from same device",
                    'metadata' => [
                        'fingerprint_hash' => $user->device_fingerprint,
                        'account_count' => $result['accounts_from_same_device'],
                        'other_user_ids' => $result['other_user_ids'],
                        'device_info' => $result['device_info'],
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
     * Get all users with same device fingerprint
     */
    public function getUsersFromSameDevice(User $user): Collection
    {
        if (!$user->device_fingerprint) {
            return collect();
        }

        return User::where('device_fingerprint', $user->device_fingerprint)
            ->where('id', '!=', $user->id)
            ->get();
    }

    /**
     * Get account count from device fingerprint
     */
    public function getAccountCountFromDevice(string $fingerprint): int
    {
        return User::where('device_fingerprint', $fingerprint)->count();
    }

    /**
     * Get all devices with suspicious clustering (5+ accounts)
     */
    public function getSuspiciousDevices(): Collection
    {
        return User::selectRaw('device_fingerprint, COUNT(*) as count')
            ->where('device_fingerprint', '!=', null)
            ->groupBy('device_fingerprint')
            ->havingRaw('COUNT(*) >= 5')
            ->pluck('device_fingerprint');
    }

    /**
     * Check if user's device is suspicious
     */
    public function isDeviceSuspicious(User $user): bool
    {
        return $this->detect($user)['is_suspicious'];
    }

    /**
     * Get device fingerprint reputation data
     */
    public function getDeviceReputationData(string $fingerprint): array
    {
        $userCount = $this->getAccountCountFromDevice($fingerprint);
        $isSuspicious = $userCount >= 5;

        $deviceFingerprint = DeviceFingerprint::where('fingerprint_hash', $fingerprint)->first();

        return [
            'fingerprint' => $fingerprint,
            'account_count' => $userCount,
            'is_suspicious' => $isSuspicious,
            'severity' => $this->calculateSeverityFromCount($userCount),
            'device_info' => $deviceFingerprint ? [
                'device_type' => $deviceFingerprint->device_type,
                'browser' => $deviceFingerprint->browser,
                'os' => $deviceFingerprint->os,
            ] : null,
            'users' => User::where('device_fingerprint', $fingerprint)->pluck('id')->toArray(),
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
     * Flag a device as suspicious
     */
    public function flagDeviceAsSuspicious(string $fingerprint): void
    {
        $devices = DeviceFingerprint::where('fingerprint_hash', $fingerprint)->get();

        foreach ($devices as $device) {
            $device->update(['is_suspicious' => true]);
        }
    }

    /**
     * Unflag a device
     */
    public function unflagDevice(string $fingerprint): void
    {
        $devices = DeviceFingerprint::where('fingerprint_hash', $fingerprint)->get();

        foreach ($devices as $device) {
            $device->update(['is_suspicious' => false]);
        }
    }

    /**
     * Create or update device fingerprint record
     */
    public function recordDeviceFingerprint(User $user, array $data): DeviceFingerprint
    {
        $fingerprint = DeviceFingerprint::where('user_id', $user->id)->first();

        if ($fingerprint) {
            $fingerprint->update($data);
        } else {
            $fingerprint = DeviceFingerprint::create(array_merge([
                'user_id' => $user->id,
            ], $data));
        }

        // Update device count
        $count = User::where('device_fingerprint', $fingerprint->fingerprint_hash)->count();
        $fingerprint->update(['device_count' => $count]);

        return $fingerprint;
    }
}
