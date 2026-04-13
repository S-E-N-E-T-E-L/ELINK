<?php

namespace App\Jobs;

use App\Models\User;
use App\Services\TrustScoreCalculator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldBeUnique;

class CalculateTrustScoreJob implements ShouldQueue, ShouldBeUnique
{
    use Queueable, SerializesModels, InteractsWithQueue;

    protected $userId;
    protected $forceRecalculate;

    /**
     * Create a new job instance.
     */
    public function __construct(int $userId, bool $forceRecalculate = false)
    {
        $this->userId = $userId;
        $this->forceRecalculate = $forceRecalculate;
    }

    /**
     * The unique ID of the job.
     */
    public function uniqueId(): string
    {
        return "trust-score-{$this->userId}";
    }

    /**
     * Execute the job.
     */
    public function handle(TrustScoreCalculator $calculator): void
    {
        $user = User::find($this->userId);

        if (!$user) {
            return;
        }

        // Calculate trust score for this user
        $calculator->calculate($user);
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['trust-score', 'user-' . $this->userId];
    }

    /**
     * Handle job failure.
     */
    public function failed(): void
    {
        \Log::error("Failed to calculate trust score for user {$this->userId}");
    }
}
