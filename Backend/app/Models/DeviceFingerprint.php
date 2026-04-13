<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DeviceFingerprint extends Model
{
    protected $table = 'device_fingerprints';

    protected $fillable = [
        'user_id',
        'fingerprint_hash',
        'fingerprint_data',
        'user_agent',
        'ip_address',
        'device_type',
        'browser',
        'os',
        'device_count',
        'is_suspicious',
    ];

    protected $casts = [
        'fingerprint_data' => 'array',
        'is_suspicious' => 'boolean',
    ];

    /**
     * Get the user
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get other users with same fingerprint
     */
    public function getOtherUsers()
    {
        return User::whereIn('id', function($q) {
            $q->select('user_id')
                ->from('device_fingerprints')
                ->where('fingerprint_hash', $this->fingerprint_hash)
                ->where('user_id', '!=', $this->user_id);
        })->get();
    }

    /**
     * Get count of users sharing this fingerprint
     */
    public function getSharedCount(): int
    {
        return self::where('fingerprint_hash', $this->fingerprint_hash)->count();
    }
}
