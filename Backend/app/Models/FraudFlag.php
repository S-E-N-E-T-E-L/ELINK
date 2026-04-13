<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class FraudFlag extends Model
{
    protected $table = 'fraud_flags';

    protected $fillable = [
        'user_id',
        'flag_type',
        'severity',
        'description',
        'metadata',
        'status',
        'resolved_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'resolved_at' => 'datetime',
    ];

    /**
     * Get the user this flag belongs to
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get active flags for a user
     */
    public static function getActiveFlags(int $userId): array
    {
        return self::where('user_id', $userId)
            ->where('status', 'active')
            ->pluck('flag_type')
            ->toArray();
    }

    /**
     * Check if a specific flag exists for user
     */
    public static function hasFlag(int $userId, string $flagType): bool
    {
        return self::where('user_id', $userId)
            ->where('flag_type', $flagType)
            ->where('status', 'active')
            ->exists();
    }

    /**
     * Mark as resolved
     */
    public function resolve(): void
    {
        $this->status = 'resolved';
        $this->resolved_at = now();
        $this->save();
    }

    /**
     * Mark as false positive
     */
    public function markFalsePositive(): void
    {
        $this->status = 'false_positive';
        $this->resolved_at = now();
        $this->save();
    }
}
