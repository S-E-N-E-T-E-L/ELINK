<?php

namespace App\Services;

use App\Models\InviteLog;
use App\Models\FraudFlag;
use App\Models\User;
use Carbon\Carbon;

class InviteVelocityDetector
{
    /**
     * Detect if user is inviting at abnormal velocity
     * Flags if >10 invites in 5 minutes
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'recent_invite_count' => 0,
            'invites_per_minute' => 0.0,
            'flag_created' => false,
        ];

        // Count completed invites in last 5 minutes
        $recentInvites = InviteLog::where('referrer_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subMinutes(5))
            ->where('status', 'completed')
            ->count();

        $result['recent_invite_count'] = $recentInvites;

        // Calculate invites per minute
        if ($recentInvites > 0) {
            $result['invites_per_minute'] = round($recentInvites / 5, 2);
        }

        // Threshold: >10 invites in 5 minutes = ~2+ per minute
        if ($recentInvites > 10) {
            $result['is_suspicious'] = true;

            // Check if flag already exists and is active
            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'HIGH_INVITE_VELOCITY')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'HIGH_INVITE_VELOCITY',
                    'severity' => $this->calculateSeverity($recentInvites),
                    'description' => "User invited {$recentInvites} users in last 5 minutes",
                    'metadata' => [
                        'invite_count' => $recentInvites,
                        'invites_per_minute' => $result['invites_per_minute'],
                        'time_window_minutes' => 5,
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
     * Calculate severity based on invite volume
     */
    private function calculateSeverity(int $inviteCount): string
    {
        if ($inviteCount > 50) {
            return 'critical';
        } elseif ($inviteCount > 30) {
            return 'high';
        } elseif ($inviteCount > 20) {
            return 'medium';
        }
        return 'low';
    }

    /**
     * Get invite velocity for a user over custom time window
     */
    public function getVelocityInWindow(User $user, int $minutes = 5): int
    {
        return InviteLog::where('referrer_id', $user->id)
            ->where('created_at', '>=', Carbon::now()->subMinutes($minutes))
            ->where('status', 'completed')
            ->count();
    }

    /**
     * Check if user exceeded invite limit recently
     */
    public function hasExceededLimit(User $user, int $limit = 10, int $minutes = 5): bool
    {
        return $this->getVelocityInWindow($user, $minutes) > $limit;
    }
}
