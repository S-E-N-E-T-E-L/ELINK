<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class TaskSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'task_id',
        'user_id',
        'status',
        'submission_data',
        'amount_earned',
        'submitted_at',
        'verified_at',
        'rejection_reason',
        'paid_at',
    ];

    protected $casts = [
        'amount_earned' => 'decimal:2',
        'submitted_at' => 'datetime',
        'verified_at' => 'datetime',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the task
     */
    public function task()
    {
        return $this->belongsTo(BusinessTask::class, 'task_id');
    }

    /**
     * Get the earner (user)
     */
    public function earner()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * Verify the submission
     */
    public function verify()
    {
        $this->status = 'verified';
        $this->verified_at = now();
        $this->save();
        
        // Mark task as completed for this user
        $this->task()->increment('completed_users');
        
        return $this;
    }

    /**
     * Reject the submission
     */
    public function reject($reason = null)
    {
        $this->status = 'rejected';
        $this->rejection_reason = $reason;
        $this->save();
        
        return $this;
    }

    /**
     * Mark as paid
     */
    public function markAsPaid()
    {
        $this->status = 'paid';
        $this->paid_at = now();
        $this->save();
        
        return $this;
    }

    /**
     * Get status badge
     */
    public function getStatusBadge()
    {
        $badges = [
            'pending' => '<span class="badge badge-warning">Pending Review</span>',
            'verified' => '<span class="badge badge-success">Verified</span>',
            'rejected' => '<span class="badge badge-danger">Rejected</span>',
            'paid' => '<span class="badge badge-info">Paid</span>',
        ];
        
        return $badges[$this->status] ?? '';
    }
}
