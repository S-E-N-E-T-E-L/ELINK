<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reward extends Model
{
    protected $fillable = [
        'user_id',
        'points',
        'type',
        'status',
        'reason',
    ];

    protected $casts = [
        'points' => 'integer',
    ];

    /**
     * Get the user associated with this reward
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get reward type label
     */
    public function getTypeLabel(): string
    {
        return match($this->type) {
            'referral_reward' => '🎁 Referral Reward',
            'bonus_reward' => '🌟 Bonus Reward',
            'claim_reward' => '✓ Claimed Reward',
            default => 'Unknown',
        };
    }

    /**
     * Get status badge
     */
    public function getStatusBadge(): string
    {
        return match($this->status) {
            'pending' => '⏳ Pending',
            'approved' => '✅ Approved',
            'rejected' => '❌ Rejected',
            'claimed' => '✓ Claimed',
            default => 'Unknown',
        };
    }

    /**
     * Get status color
     */
    public function getStatusColor(): string
    {
        return match($this->status) {
            'pending' => 'yellow',
            'approved' => 'green',
            'rejected' => 'red',
            'claimed' => 'blue',
            default => 'gray',
        };
    }
}
