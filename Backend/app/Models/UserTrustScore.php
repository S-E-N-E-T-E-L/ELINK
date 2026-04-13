<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserTrustScore extends Model
{
    protected $table = 'user_trust_scores';

    protected $fillable = [
        'user_id',
        'score',
        'account_age_bonus',
        'activity_bonus',
        'invite_velocity_penalty',
        'cluster_risk_penalty',
        'sybil_pattern_penalty',
        'status',
        'risk_flags',
        'fraud_indicators',
        'last_calculated_at',
    ];

    protected $casts = [
        'risk_flags' => 'array',
        'fraud_indicators' => 'array',
        'last_calculated_at' => 'datetime',
    ];

    /**
     * Get the user this trust score belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if user is trusted
     */
    public function isTrusted(): bool
    {
        return $this->score > 80;
    }

    /**
     * Check if user is normal
     */
    public function isNormal(): bool
    {
        return $this->score >= 50 && $this->score <= 80;
    }

    /**
     * Check if user is suspicious
     */
    public function isSuspicious(): bool
    {
        return $this->score >= 30 && $this->score < 50;
    }

    /**
     * Check if user is high risk
     */
    public function isHighRisk(): bool
    {
        return $this->score < 30;
    }

    /**
     * Add risk flag
     */
    public function addRiskFlag(string $flag): void
    {
        $flags = $this->risk_flags ?? [];
        if (!in_array($flag, $flags)) {
            $flags[] = $flag;
            $this->risk_flags = $flags;
            $this->save();
        }
    }

    /**
     * Get risk flags as array
     */
    public function getRiskFlagsArray(): array
    {
        return $this->risk_flags ?? [];
    }

    /**
     * Update status based on score
     */
    public function updateStatus(): void
    {
        if ($this->score > 80) {
            $this->status = 'trusted';
        } elseif ($this->score >= 50) {
            $this->status = 'normal';
        } elseif ($this->score >= 30) {
            $this->status = 'suspicious';
        } else {
            $this->status = 'high_risk';
        }
        $this->save();
    }
}
