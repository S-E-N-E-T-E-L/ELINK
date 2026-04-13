<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TrustScore extends Model
{
    protected $fillable = [
        'user_id',
        'score',
        'invite_count',
        'valid_referrals',
        'suspicious_count',
        'is_flagged',
        'flags_reason',
        'last_invite_at',
    ];

    protected $casts = [
        'last_invite_at' => 'datetime',
    ];

    /**
     * Get the user associated with this trust score
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Calculate trust score based on referral activity
     */
    public static function calculateScore(User $user): int
    {
        $baseScore = 50;
        $inviteBonus = $user->referrals()->count() * 5;
        $suspiciousPenalty = 0;

        // Get trust score to check for suspicious activity
        $trustScore = $user->trustScore;
        if ($trustScore && $trustScore->suspicious_count > 0) {
            $suspiciousPenalty = $trustScore->suspicious_count * 10;
        }

        // Calculate final score (min 0, max 100)
        $finalScore = max(0, min(100, $baseScore + $inviteBonus - $suspiciousPenalty));

        return $finalScore;
    }

    /**
     * Check if user has suspicious activity
     */
    public function hasSuspiciousActivity(): bool
    {
        return $this->is_flagged || $this->suspicious_count > 0;
    }

    /**
     * Get suspension status
     */
    public function getStatusBadge(): string
    {
        if ($this->is_flagged) {
            return 'flagged';
        }

        if ($this->score >= 80) {
            return 'excellent';
        }

        if ($this->score >= 60) {
            return 'good';
        }

        if ($this->score >= 40) {
            return 'fair';
        }

        return 'low';
    }

    /**
     * Get trust score label
     */
    public function getScoreLabel(): string
    {
        $status = $this->getStatusBadge();

        return match($status) {
            'flagged' => '🚩 Flagged',
            'excellent' => '⭐ Excellent',
            'good' => '✓ Good',
            'fair' => '⚠️ Fair',
            'low' => '❌ Low',
            default => 'Unknown',
        };
    }
}
