<?php

namespace App\Jobs;

use App\Models\User;
use App\Models\UserTrustScore;
use App\Services\TrustScoreCalculator;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Queue\SerializesModels;
use Carbon\Carbon;

class BulkCalculateTrustScoresJob implements ShouldQueue
{
    use Queueable, SerializesModels;

    protected $staleHours;
    protected $batchSize;

    /**
     * Create a new job instance.
     */
    public function __construct(int $staleHours = 24, int $batchSize = 100)
    {
        $this->staleHours = $staleHours;
        $this->batchSize = $batchSize;
    }

    /**
     * Execute the job.
     */
    public function handle(TrustScoreCalculator $calculator): void
    {
        // Get all users with stale trust scores
        $staleCutoff = Carbon::now()->subHours($this->staleHours);

        $userIds = UserTrustScore::where('last_calculated_at', '<', $staleCutoff)
            ->pluck('user_id')
            ->chunk($this->batchSize);

        $totalRecalculated = 0;

        foreach ($userIds as $chunk) {
            foreach ($chunk as $userId) {
                CalculateTrustScoreJob::dispatch($userId);
                $totalRecalculated++;
            }
        }

        \Log::info("Bulk trust score recalculation queued for {$totalRecalculated} users");
    }

    /**
     * Get the tags that should be assigned to the job.
     */
    public function tags(): array
    {
        return ['trust-score', 'bulk-calculation'];
    }
}
