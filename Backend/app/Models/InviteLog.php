<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class InviteLog extends Model
{
    protected $table = 'invite_logs';

    protected $fillable = [
        'referrer_id',
        'referred_id',
        'invite_code',
        'clicked_at',
        'registered_at',
        'ip_address',
        'user_agent',
        'device_fingerprint',
        'status',
    ];

    protected $casts = [
        'clicked_at' => 'datetime',
        'registered_at' => 'datetime',
    ];

    /**
     * Get the referrer
     */
    public function referrer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    /**
     * Get the referred user
     */
    public function referred(): BelongsTo
    {
        return $this->belongsTo(User::class, 'referred_id');
    }

    /**
     * Get invites in last N minutes
     */
    public static function getRecentInvites(int $userId, int $minutes = 5): int
    {
        return self::where('referrer_id', $userId)
            ->where('created_at', '>=', Carbon::now()->subMinutes($minutes))
            ->where('status', 'completed')
            ->count();
    }

    /**
     * Get completed referrals
     */
    public static function getCompletedReferrals(int $userId): int
    {
        return self::where('referrer_id', $userId)
            ->where('status', 'completed')
            ->count();
    }
}
