<?php

namespace App\Services;

use App\Models\FraudFlag;
use App\Models\Referral;
use App\Models\User;

class CircularReferralDetector
{
    /**
     * Detect circular referral patterns (A invites B, B invites C, C invites A)
     */
    public function detect(User $user): array
    {
        $result = [
            'is_suspicious' => false,
            'cycles_found' => [],
            'flag_created' => false,
        ];

        // Get all users this user has invited
        $directInvites = Referral::where('referrer_id', $user->id)->pluck('referred_id')->toArray();

        if (empty($directInvites)) {
            return $result;
        }

        // Check if any of the invited users have invited the original user back
        foreach ($directInvites as $invitedUserId) {
            $cycles = $this->detectCycleFrom($user->id, $invitedUserId, [$user->id, $invitedUserId]);

            if (!empty($cycles)) {
                $result['is_suspicious'] = true;
                $result['cycles_found'] = array_merge($result['cycles_found'], $cycles);
            }
        }

        // If suspicious, create flag
        if ($result['is_suspicious']) {
            $existingFlag = FraudFlag::where('user_id', $user->id)
                ->where('flag_type', 'CIRCULAR_REFERRAL')
                ->where('status', 'active')
                ->first();

            if (!$existingFlag) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'CIRCULAR_REFERRAL',
                    'severity' => 'high',
                    'description' => 'User is part of circular referral chain(s)',
                    'metadata' => [
                        'cycles_found' => $result['cycles_found'],
                        'cycle_count' => count($result['cycles_found']),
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
     * Recursively detect cycles in referral chain
     */
    private function detectCycleFrom(int $originUser, int $currentUser, array $chain, int $maxDepth = 5): array
    {
        $cycles = [];

        // Prevent infinite recursion
        if (count($chain) > $maxDepth) {
            return $cycles;
        }

        // Get users invited by current user
        $nextInvites = Referral::where('referrer_id', $currentUser)->pluck('referred_id')->toArray();

        foreach ($nextInvites as $nextUserId) {
            if ($nextUserId === $originUser) {
                // Cycle detected!
                $cycles[] = array_merge($chain, [$nextUserId]);
            } elseif (!in_array($nextUserId, $chain)) {
                // Continue searching deeper
                $deeperCycles = $this->detectCycleFrom($originUser, $nextUserId, array_merge($chain, [$nextUserId]), $maxDepth);
                $cycles = array_merge($cycles, $deeperCycles);
            }
        }

        return $cycles;
    }

    /**
     * Get all cycles involving a user
     */
    public function getCycles(User $user): array
    {
        return $this->detect($user)['cycles_found'];
    }

    /**
     * Check if user is in any circular referral pattern
     */
    public function isInCycle(User $user): bool
    {
        return $this->detect($user)['is_suspicious'];
    }
}
