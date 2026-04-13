<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PayoutRequest extends Model
{
    protected $table = 'payout_requests';

    protected $fillable = [
        'user_id',
        'amount',
        'payout_method',
        'payout_account',
        'status',
        'requested_at',
        'processed_at',
        'transaction_id',
    ];

    protected $casts = [
        'requested_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    /**
     * Get the user who requested the payout
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Mark payout as processed
     */
    public function markAsProcessed($transactionId = null)
    {
        $this->status = 'processed';
        $this->processed_at = now();
        if ($transactionId) {
            $this->transaction_id = $transactionId;
        }
        $this->save();
    }

    /**
     * Mark payout as failed
     */
    public function markAsFailed()
    {
        $this->status = 'failed';
        $this->save();
    }

    /**
     * Get status badge HTML
     */
    public function getStatusBadge(): string
    {
        $badges = [
            'pending' => '<span class="badge bg-warning text-dark">Pending</span>',
            'processed' => '<span class="badge bg-success">Processed</span>',
            'failed' => '<span class="badge bg-danger">Failed</span>',
        ];

        return $badges[$this->status] ?? '<span class="badge bg-secondary">Unknown</span>';
    }
}
