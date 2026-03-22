<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wallet extends Model
{
    protected $fillable = [
        'user_id',
        'balance',
        'claimed',
    ];

    protected $casts = [
        'balance' => 'integer',
        'claimed' => 'integer',
    ];

    /**
     * Get the user associated with this wallet
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the rewards for this wallet
     */
    public function rewards(): HasMany
    {
        return $this->user->rewards();
    }

    /**
     * Get available balance (not yet claimed)
     */
    public function getAvailableBalance(): int
    {
        return $this->balance - $this->claimed;
    }

    /**
     * Add points to wallet
     */
    public function addPoints(int $points, string $type = 'referral_reward'): bool
    {
        // Prevent duplicate rewards within 60 seconds
        $recentReward = $this->user->rewards()
            ->where('type', $type)
            ->where('status', 'pending')
            ->where('created_at', '>=', now()->subSeconds(60))
            ->exists();

        if ($recentReward) {
            return false;
        }

        $this->increment('balance', $points);

        $this->user->rewards()->create([
            'points' => $points,
            'type' => $type,
            'status' => 'pending',
            'reason' => ucfirst(str_replace('_', ' ', $type)),
        ]);

        return true;
    }

    /**
     * Claim points from wallet
     */
    public function claimPoints(int $points): bool
    {
        if ($this->getAvailableBalance() < $points) {
            return false;
        }

        // Check user's trust score
        $trustScore = $this->user->trustScore;
        if ($trustScore && $trustScore->score < 40) {
            return false;
        }

        $this->increment('claimed', $points);

        $this->user->rewards()->create([
            'points' => $points,
            'type' => 'claim_reward',
            'status' => 'claimed',
            'reason' => 'Reward claimed by user',
        ]);

        return true;
    }

    /**
     * Get wallet statistics
     */
    public function getStats(): array
    {
        return [
            'total_earned' => $this->balance,
            'claimed' => $this->claimed,
            'available' => $this->getAvailableBalance(),
            'pending_rewards' => $this->user->rewards()
                ->where('status', 'pending')
                ->sum('points'),
        ];
    }
}
