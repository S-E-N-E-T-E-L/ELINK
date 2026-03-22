<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\TrustScoreCalculator;
use Illuminate\Console\Command;

class CalculateTrustScores extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fraud:calculate-trust-scores
                            {--users= : Specific user IDs to calculate (comma-separated)}
                            {--all : Calculate all users}
                            {--stale : Only calculate stale scores (>24 hours old)}
                            {--chunk=100 : Number of users to process per iteration}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Calculate or recalculate trust scores for users using the anti-sybil detection system';

    protected $calculator;

    public function __construct(TrustScoreCalculator $calculator)
    {
        parent::__construct();
        $this->calculator = $calculator;
    }

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $this->info('Starting trust score calculation...');

        $userIds = null;

        if ($this->option('users')) {
            $userIds = array_map('intval', explode(',', $this->option('users')));
            $this->info("Calculating for users: " . implode(', ', $userIds));
        } elseif ($this->option('stale')) {
            $users = $this->calculator->getUsersNeedingRecalculation(24);
            $userIds = $users->pluck('id')->toArray();
            $this->info("Found " . count($userIds) . " users with stale trust scores");
        } elseif (!$this->option('all')) {
            $this->error('Please specify --all, --users=id1,id2,id3, or --stale');
            return 1;
        }

        $start = now();
        $count = $this->calculator->bulkCalculate($userIds, $this->option('chunk'));
        $duration = $start->diffInSeconds(now());

        $this->info("Successfully calculated trust scores for {$count} users in {$duration} seconds");
        return 0;
    }
}
