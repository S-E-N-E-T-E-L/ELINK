<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class BusinessTask extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'title',
        'description',
        'type',
        'app_url',
        'website_url',
        'amount_per_user',
        'target_users',
        'completed_users',
        'total_budget',
        'total_spent',
        'category',
        'requirements',
        'status',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'amount_per_user' => 'decimal:2',
        'total_budget' => 'decimal:2',
        'total_spent' => 'decimal:2',
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
    ];

    /**
     * Get the business owner
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get all task submissions
     */
    public function submissions()
    {
        return $this->hasMany(TaskSubmission::class, 'task_id');
    }

    /**
     * Get verified submissions only
     */
    public function verifiedSubmissions()
    {
        return $this->submissions()->where('status', 'verified');
    }

    /**
     * Get completion percentage
     */
    public function getCompletionPercentage()
    {
        if ($this->target_users === 0) {
            return 0;
        }
        return round(($this->completed_users / $this->target_users) * 100, 2);
    }

    /**
     * Get remaining users needed
     */
    public function getRemainingUsers()
    {
        return max(0, $this->target_users - $this->completed_users);
    }

    /**
     * Get remaining budget
     */
    public function getRemainingBudget()
    {
        return $this->total_budget - $this->total_spent;
    }

    /**
     * Check if task can accept more submissions
     */
    public function canAcceptSubmissions()
    {
        return $this->status === 'active' 
            && $this->completed_users < $this->target_users
            && $this->getRemainingBudget() > 0;
    }

    /**
     * Complete a user submission
     */
    public function completeSubmission()
    {
        $this->completed_users++;
        $this->total_spent += $this->amount_per_user;
        
        if ($this->completed_users >= $this->target_users) {
            $this->status = 'completed';
        }
        
        $this->save();
    }
}
