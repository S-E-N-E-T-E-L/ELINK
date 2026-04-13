<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\FraudActionHandler;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;

class ApplyAutomatedFraudActionsJob implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $userId;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId)
    {
        $this->userId = $userId;
    }

    /**
     * Execute the job.
     */
    public function handle(FraudActionHandler $actionHandler): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            return;
        }

        // Apply automated actions based on trust score
        $actionHandler->applyActionsBasedOnScore($user);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['fraud-action', 'user-' . $this->userId];
    }

    /**
     * Handle job failure.
     */
    public function failed(): void
    {
        \Log::error("Failed to apply fraud actions for user {$this->userId}");
    }
}
