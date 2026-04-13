<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\FraudFlag;
use App\Services\InviteVelocityDetector;
use App\Services\CircularReferralDetector;
use App\Services\ClusterDetector;
use App\Services\AccountAgeAnalyzer;
use App\Services\IPAddressAnalyzer;
use App\Services\DeviceFingerprintAnalyzer;
use Illuminate\Console\Command;

class DetectFraudPatterns extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'fraud:detect-patterns
                            {--detection=all : Type of detection (velocity|circular|cluster|account-age|ip|device|all)}
                            {--limit=100 : Maximum number of users to check}
                            {--recent : Only check recent activity}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Run fraud detection patterns across user base';

    public function handle(): int
    {
        $this->info('Starting fraud pattern detection...');

        $detection = $this->option('detection');
        $limit = $this->option('limit');
        $recent = $this->option('recent');

        // Get users to check
        $users = User::query();
        if ($recent) {
            $users->where('last_invite_at', '>=', now()->subDays(7));
        }
        $users = $users->limit($limit)->get();

        $this->info("Checking " . $users->count() . " users...\n");

        $results = [
            'velocity' => 0,
            'circular' => 0,
            'cluster' => 0,
            'account_age' => 0,
            'ip' => 0,
            'device' => 0,
            'total_flags' => 0,
        ];

        foreach ($users as $user) {
            $this->detectForUser($user, $detection, $results);
        }

        // Display results
        $this->line("\n" . str_repeat('=', 50));
        $this->info('Detection Results:');
        $this->line(str_repeat('=', 50));
        
        if ($detection === 'all' || $detection === 'velocity') {
            $this->line("  Velocity Issues Found: {$results['velocity']}");
        }
        if ($detection === 'all' || $detection === 'circular') {
            $this->line("  Circular Patterns Found: {$results['circular']}");
        }
        if ($detection === 'all' || $detection === 'cluster') {
            $this->line("  Cluster Issues Found: {$results['cluster']}");
        }
        if ($detection === 'all' || $detection === 'account-age') {
            $this->line("  Account Age Issues Found: {$results['account_age']}");
        }
        if ($detection === 'all' || $detection === 'ip') {
            $this->line("  IP Issues Found: {$results['ip']}");
        }
        if ($detection === 'all' || $detection === 'device') {
            $this->line("  Device Issues Found: {$results['device']}");
        }

        $this->info("\nTotal Fraud Flags Created: {$results['total_flags']}");

        return 0;
    }

    private function detectForUser(User $user, string $detection, array &$results): void
    {
        if ($detection === 'velocity' || $detection === 'all') {
            $detector = app(InviteVelocityDetector::class);
            if ($detector->detect($user)['flag_created']) {
                $results['velocity']++;
                $results['total_flags']++;
                $this->comment("  ✓ Velocity issue found for user {$user->id}");
            }
        }

        if ($detection === 'circular' || $detection === 'all') {
            $detector = app(CircularReferralDetector::class);
            if ($detector->detect($user)['flag_created']) {
                $results['circular']++;
                $results['total_flags']++;
                $this->comment("  ✓ Circular pattern found for user {$user->id}");
            }
        }

        if ($detection === 'cluster' || $detection === 'all') {
            $detector = app(ClusterDetector::class);
            if ($detector->detect($user)['flag_created']) {
                $results['cluster']++;
                $results['total_flags']++;
                $this->comment("  ✓ Cluster issue found for user {$user->id}");
            }
        }

        if ($detection === 'account-age' || $detection === 'all') {
            $detector = app(AccountAgeAnalyzer::class);
            if ($detector->detect($user)['flag_created']) {
                $results['account_age']++;
                $results['total_flags']++;
                $this->comment("  ✓ Account age issue found for user {$user->id}");
            }
        }

        if ($detection === 'ip' || $detection === 'all') {
            $detector = app(IPAddressAnalyzer::class);
            if ($detector->detect($user)['flag_created']) {
                $results['ip']++;
                $results['total_flags']++;
                $this->comment("  ✓ IP issue found for user {$user->id}");
            }
        }

        if ($detection === 'device' || $detection === 'all') {
            $detector = app(DeviceFingerprintAnalyzer::class);
            if ($detector->detect($user)['flag_created']) {
                $results['device']++;
                $results['total_flags']++;
                $this->comment("  ✓ Device issue found for user {$user->id}");
            }
        }
    }
}
