<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Referral;
use App\Models\UserTrustScore;
use App\Models\FraudFlag;
use App\Models\InviteLog;
use App\Models\DeviceFingerprint;
use App\Models\Wallet;
use App\Models\BusinessTask;
use App\Models\TaskSubmission;
use App\Models\Reward;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class DemoDataSeeder extends Seeder
{
    private $trustUsers = [];
    private $normalUsers = [];
    private $suspiciousUsers = [];
    private $fraudUsers = [];
    private $ipAddresses = [];
    private $deviceFingerprints = [];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        echo "\n🌱 Starting Demo Data Generation...\n\n";

        // Generate IP addresses and device fingerprints
        $this->generateIpAddresses();
        $this->generateDeviceFingerprints();

        // Create users by trust level
        echo "📝 Creating High Trust Users (10)...\n";
        $this->trustUsers = $this->createHighTrustUsers();

        echo "👥 Creating Normal Users (30)...\n";
        $this->normalUsers = $this->createNormalUsers();

        echo "⚠️  Creating Suspicious Users (10)...\n";
        $this->suspiciousUsers = $this->createSuspiciousUsers();

        echo "🚫 Creating Fraud Users (5)...\n";
        $this->fraudUsers = $this->createFraudUsers();

        // Generate referral networks
        echo "\n🔗 Building Referral Networks...\n";
        $this->generateReferralNetworks();

        // Generate trust scores
        echo "\n📊 Calculating Trust Scores...\n";
        $this->generateTrustScores();

        // Generate fraud flags
        echo "\n🚨 Creating Fraud Flags...\n";
        $this->generateFraudFlags();

        // Generate invite logs
        echo "\n📋 Generating Invite Logs...\n";
        $this->generateInviteLogs();

        // Generate business tasks
        echo "\n💼 Creating Business Tasks...\n";
        $this->generateBusinessTasks();

        // Generate wallet data
        echo "\n💰 Initializing Wallets...\n";
        $this->generateWalletData();

        echo "\n✅ Demo data generation complete!\n";
        echo "Total Users Created: " . (count($this->trustUsers) + count($this->normalUsers) + count($this->suspiciousUsers) + count($this->fraudUsers)) . "\n";
        echo "📊 Platform is ready to showcase!\n\n";
    }

    /**
     * Generate IP addresses for realistic clustering
     */
    private function generateIpAddresses(): void
    {
        // Generate some "office" IP ranges
        for ($i = 1; $i <= 20; $i++) {
            $this->ipAddresses[] = "192.168.$i.0";
        }

        // Generate some "residential" IP ranges
        for ($i = 1; $i <= 30; $i++) {
            $this->ipAddresses[] = "10.0.$i.0";
        }

        // Generate random IPs
        for ($i = 0; $i < 50; $i++) {
            $this->ipAddresses[] = fake()->ipv4();
        }
    }

    /**
     * Generate device fingerprints
     */
    private function generateDeviceFingerprints(): void
    {
        // Desktop fingerprints
        $this->deviceFingerprints[] = hash('sha256', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36');
        $this->deviceFingerprints[] = hash('sha256', 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36');
        $this->deviceFingerprints[] = hash('sha256', 'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36');

        // Mobile fingerprints
        $this->deviceFingerprints[] = hash('sha256', 'Mozilla/5.0 (iPhone; CPU iPhone OS 15_0 like Mac OS X)');
        $this->deviceFingerprints[] = hash('sha256', 'Mozilla/5.0 (Linux; Android 12)');

        // Generate random device fingerprints
        for ($i = 0; $i < 50; $i++) {
            $this->deviceFingerprints[] = hash('sha256', fake()->userAgent());
        }
    }

    /**
     * Create 10 high trust users
     */
    private function createHighTrustUsers(): array
    {
        $users = [];
        $baseDate = now()->subMonths(12);

        for ($i = 1; $i <= 10; $i++) {
            $createdAt = $baseDate->copy()->addDays(rand(0, 300));
            $user = User::create([
                'name' => fake()->name(),
                'email' => "trusted.user{$i}@senetel.demo",
                'password' => Hash::make('password123'),
                'user_type' => fake()->randomElement(['earner', 'business']),
                'account_type' => fake()->randomElement(['earner', 'business']),
                'referral_code' => substr(md5(time() . $i), 0, 8),
                'ip_address' => $this->ipAddresses[array_rand($this->ipAddresses)],
                'device_fingerprint' => $this->deviceFingerprints[array_rand($this->deviceFingerprints)],
                'invite_count' => rand(5, 15),
                'activity_score' => rand(75, 100),
                'last_invite_at' => $createdAt->copy()->addDays(rand(5, 60)),
                'is_flagged' => false,
                'fraud_status' => 'clean',
                'last_login_at' => now()->subDays(rand(0, 7)),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Create wallet
            Wallet::create([
                'user_id' => $user->id,
                'balance' => rand(50, 200),
                'claimed' => rand(0, 50),
            ]);

            $users[] = $user;
        }

        return $users;
    }

    /**
     * Create 30 normal users
     */
    private function createNormalUsers(): array
    {
        $users = [];
        $baseDate = now()->subMonths(8);

        for ($i = 1; $i <= 30; $i++) {
            $createdAt = $baseDate->copy()->addDays(rand(0, 240));
            $user = User::create([
                'name' => fake()->name(),
                'email' => "normal.user{$i}@senetel.demo",
                'password' => Hash::make('password123'),
                'user_type' => fake()->randomElement(['earner', 'business']),
                'account_type' => fake()->randomElement(['earner', 'business']),
                'referral_code' => substr(md5(time() . $i . 'normal'), 0, 8),
                'ip_address' => $this->ipAddresses[array_rand($this->ipAddresses)],
                'device_fingerprint' => $this->deviceFingerprints[array_rand($this->deviceFingerprints)],
                'invite_count' => rand(2, 8),
                'activity_score' => rand(50, 75),
                'last_invite_at' => $createdAt->copy()->addDays(rand(0, 60)),
                'is_flagged' => false,
                'fraud_status' => 'clean',
                'last_login_at' => now()->subDays(rand(0, 30)),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Create wallet
            Wallet::create([
                'user_id' => $user->id,
                'balance' => rand(10, 100),
                'claimed' => rand(0, 30),
            ]);

            $users[] = $user;
        }

        return $users;
    }

    /**
     * Create 10 suspicious users
     */
    private function createSuspiciousUsers(): array
    {
        $users = [];
        $baseDate = now()->subMonths(4);

        for ($i = 1; $i <= 10; $i++) {
            $createdAt = $baseDate->copy()->addDays(rand(0, 120));
            $user = User::create([
                'name' => fake()->name(),
                'email' => "suspicious.user{$i}@senetel.demo",
                'password' => Hash::make('password123'),
                'user_type' => 'earner',
                'account_type' => fake()->randomElement(['earner', 'business']),
                'referral_code' => substr(md5(time() . $i . 'susp'), 0, 8),
                'ip_address' => $this->ipAddresses[array_rand($this->ipAddresses)], // May share IPs
                'device_fingerprint' => $this->deviceFingerprints[array_rand($this->deviceFingerprints)],
                'invite_count' => rand(15, 40), // High velocity
                'activity_score' => rand(20, 45), // Low activity
                'last_invite_at' => $createdAt->copy()->addHours(rand(1, 48)),
                'is_flagged' => true,
                'fraud_status' => 'suspicious',
                'last_login_at' => now()->subDays(rand(1, 20)),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Create wallet
            Wallet::create([
                'user_id' => $user->id,
                'balance' => rand(0, 20),
                'claimed' => 0,
            ]);

            $users[] = $user;
        }

        return $users;
    }

    /**
     * Create 5 fraud users with shared IP addresses
     */
    private function createFraudUsers(): array
    {
        $users = [];
        $fraudIp = '192.168.100.1'; // Shared fraud network
        $baseDate = now()->subMonths(2);

        for ($i = 1; $i <= 5; $i++) {
            $createdAt = $baseDate->copy()->addDays(rand(0, 60));
            $user = User::create([
                'name' => fake()->name(),
                'email' => "fraud.user{$i}@senetel.demo",
                'password' => Hash::make('password123'),
                'user_type' => 'earner',
                'account_type' => 'earner',
                'referral_code' => substr(md5(time() . $i . 'fraud'), 0, 8),
                'ip_address' => $fraudIp, // All share same IP
                'device_fingerprint' => $this->deviceFingerprints[0], // All share same device
                'invite_count' => rand(30, 100), // Very high velocity
                'activity_score' => rand(0, 15), // Minimal activity
                'last_invite_at' => $createdAt->copy()->addHours(rand(0, 24)),
                'is_flagged' => true,
                'fraud_status' => 'blocked',
                'last_login_at' => now()->subDays(rand(0, 7)),
                'created_at' => $createdAt,
                'updated_at' => $createdAt,
            ]);

            // Create wallet
            Wallet::create([
                'user_id' => $user->id,
                'balance' => 0,
                'claimed' => 0,
            ]);

            $users[] = $user;
        }

        return $users;
    }

    /**
     * Generate realistic referral networks
     */
    private function generateReferralNetworks(): void
    {
        // Create network from high trust users as roots
        foreach ($this->trustUsers as $trustUser) {
            $referralCount = rand(2, 6);
            $referrals = $this->normalUsers;

            shuffle($referrals);

            for ($i = 0; $i < $referralCount && $i < count($referrals); $i++) {
                Referral::create([
                    'referrer_id' => $trustUser->id,
                    'referred_id' => $referrals[$i]->id,
                ]);

                // Create nested referrals
                if (rand(1, 3) === 1) {
                    $this->createNestedReferrals($referrals[$i]);
                }
            }
        }

        // Create suspicious connections (high velocity)
        foreach ($this->suspiciousUsers as $suspUser) {
            $targets = array_merge(
                array_slice($this->normalUsers, rand(0, 10), rand(3, 8)),
                array_slice($this->normalUsers, rand(10, 20), rand(2, 5))
            );

            foreach ($targets as $target) {
                Referral::create([
                    'referrer_id' => $suspUser->id,
                    'referred_id' => $target->id,
                ]);
            }
        }

        // Create problematic fraud network (loops, clusters)
        if (count($this->fraudUsers) >= 2) {
            // Create a loop: A -> B -> C -> A
            $fraudUsers = $this->fraudUsers;

            if (count($fraudUsers) >= 3) {
                Referral::create([
                    'referrer_id' => $fraudUsers[0]->id,
                    'referred_id' => $fraudUsers[1]->id,
                ]);

                Referral::create([
                    'referrer_id' => $fraudUsers[1]->id,
                    'referred_id' => $fraudUsers[2]->id,
                ]);

                Referral::create([
                    'referrer_id' => $fraudUsers[2]->id,
                    'referred_id' => $fraudUsers[0]->id,
                ]);
            }
        }
    }

    /**
     * Create nested referral chains
     */
    private function createNestedReferrals(User $parent): void
    {
        $childCount = rand(1, 3);
        $availableUsers = collect($this->normalUsers)->filter(fn($u) => 
            Referral::where('referred_id', $u->id)->doesntExist()
        )->all();

        shuffle($availableUsers);

        for ($i = 0; $i < $childCount && $i < count($availableUsers); $i++) {
            Referral::create([
                'referrer_id' => $parent->id,
                'referred_id' => $availableUsers[$i]->id,
            ]);
        }
    }

    /**
     * Generate trust scores for all users
     */
    private function generateTrustScores(): void
    {
        // High trust users
        foreach ($this->trustUsers as $user) {
            $score = rand(80, 100);
            UserTrustScore::create([
                'user_id' => $user->id,
                'score' => $score,
                'status' => 'trusted',
                'account_age_bonus' => rand(15, 25),
                'activity_bonus' => rand(15, 20),
                'invite_velocity_penalty' => 0,
                'cluster_risk_penalty' => 0,
                'sybil_pattern_penalty' => 0,
                'risk_flags' => [],
                'fraud_indicators' => [
                    'velocity_check' => false,
                    'circular_check' => false,
                    'cluster_check' => false,
                    'account_age_check' => false,
                    'ip_check' => false,
                    'device_check' => false,
                ],
                'last_calculated_at' => now(),
            ]);
        }

        // Normal users
        foreach ($this->normalUsers as $user) {
            $score = rand(50, 79);
            UserTrustScore::create([
                'user_id' => $user->id,
                'score' => $score,
                'status' => 'normal',
                'account_age_bonus' => rand(5, 15),
                'activity_bonus' => rand(10, 15),
                'invite_velocity_penalty' => rand(0, 10),
                'cluster_risk_penalty' => 0,
                'sybil_pattern_penalty' => 0,
                'risk_flags' => [],
                'fraud_indicators' => [
                    'velocity_check' => false,
                    'circular_check' => false,
                    'cluster_check' => false,
                    'account_age_check' => false,
                    'ip_check' => false,
                    'device_check' => false,
                ],
                'last_calculated_at' => now(),
            ]);
        }

        // Suspicious users
        foreach ($this->suspiciousUsers as $user) {
            $score = rand(30, 49);
            UserTrustScore::create([
                'user_id' => $user->id,
                'score' => $score,
                'status' => 'suspicious',
                'account_age_bonus' => rand(2, 8),
                'activity_bonus' => rand(0, 5),
                'invite_velocity_penalty' => rand(15, 25),
                'cluster_risk_penalty' => rand(5, 15),
                'sybil_pattern_penalty' => 0,
                'risk_flags' => ['HIGH_VELOCITY', 'LOW_ACTIVITY'],
                'fraud_indicators' => [
                    'velocity_check' => true,
                    'circular_check' => false,
                    'cluster_check' => true,
                    'account_age_check' => true,
                    'ip_check' => rand(0, 1) === 1,
                    'device_check' => false,
                ],
                'last_calculated_at' => now(),
            ]);
        }

        // Fraud users
        foreach ($this->fraudUsers as $user) {
            $score = rand(0, 29);
            UserTrustScore::create([
                'user_id' => $user->id,
                'score' => $score,
                'status' => 'high_risk',
                'account_age_bonus' => 0,
                'activity_bonus' => 0,
                'invite_velocity_penalty' => 25,
                'cluster_risk_penalty' => 20,
                'sybil_pattern_penalty' => 30,
                'risk_flags' => ['HIGH_INVITE_VELOCITY', 'SAME_IP_CLUSTER', 'DEVICE_CLUSTERING', 'LOW_ACTIVITY_PATTERN'],
                'fraud_indicators' => [
                    'velocity_check' => true,
                    'circular_check' => rand(0, 1) === 1,
                    'cluster_check' => true,
                    'account_age_check' => true,
                    'ip_check' => true,
                    'device_check' => true,
                ],
                'last_calculated_at' => now(),
            ]);
        }
    }

    /**
     * Generate fraud flags
     */
    private function generateFraudFlags(): void
    {
        // Suspicious users get flags
        foreach ($this->suspiciousUsers as $user) {
            FraudFlag::create([
                'user_id' => $user->id,
                'flag_type' => 'HIGH_INVITE_VELOCITY',
                'severity' => 'high',
                'description' => 'User creating invites at unusual velocity',
                'metadata' => [
                    'velocity' => rand(15, 40),
                    'window_minutes' => 5,
                ],
                'status' => 'active',
            ]);

            if (rand(0, 1)) {
                FraudFlag::create([
                    'user_id' => $user->id,
                    'flag_type' => 'LOW_ACTIVITY_HIGH_INVITES',
                    'severity' => 'medium',
                    'description' => 'Minimal account activity despite high referrals',
                    'metadata' => [
                        'activity_score' => $user->activity_score,
                        'referral_count' => $user->invite_count,
                    ],
                    'status' => 'active',
                ]);
            }
        }

        // Fraud users get multiple critical flags
        foreach ($this->fraudUsers as $user) {
            FraudFlag::create([
                'user_id' => $user->id,
                'flag_type' => 'HIGH_INVITE_VELOCITY',
                'severity' => 'critical',
                'description' => 'Extremely rapid invite generation detected',
                'metadata' => [
                    'velocity' => rand(50, 100),
                    'window_minutes' => 5,
                    'threshold_exceeded_by' => rand(3, 8) . 'x',
                ],
                'status' => 'active',
            ]);

            FraudFlag::create([
                'user_id' => $user->id,
                'flag_type' => 'SAME_IP_CLUSTER',
                'severity' => 'critical',
                'description' => 'Multiple accounts from identical IP address',
                'metadata' => [
                    'ip_address' => $user->ip_address,
                    'accounts_from_ip' => rand(3, 5),
                    'related_user_ids' => array_slice(
                        array_map(fn($u) => $u->id, $this->fraudUsers),
                        0,
                        rand(2, 3)
                    ),
                ],
                'status' => 'active',
            ]);

            FraudFlag::create([
                'user_id' => $user->id,
                'flag_type' => 'SAME_DEVICE_FINGERPRINT',
                'severity' => 'critical',
                'description' => 'Device fingerprint shared with multiple accounts',
                'metadata' => [
                    'fingerprint_hash' => substr($user->device_fingerprint, 0, 16) . '...',
                    'accounts_from_device' => rand(3, 5),
                ],
                'status' => 'active',
            ]);
        }
    }

    /**
     * Generate invite logs for realistic activity
     */
    private function generateInviteLogs(): void
    {
        $allUsers = array_merge($this->trustUsers, $this->normalUsers, $this->suspiciousUsers, $this->fraudUsers);

        foreach ($this->trustUsers as $user) {
            for ($i = 0; $i < min($user->invite_count, 10); $i++) {
                $referredUser = $allUsers[array_rand($allUsers)];

                if ($referredUser->id === $user->id) {
                    continue; // Skip self-referrals
                }

                InviteLog::create([
                    'referrer_id' => $user->id,
                    'referred_id' => $referredUser->id,
                    'ip_address' => $user->ip_address,
                    'device_fingerprint' => $user->device_fingerprint,
                    'status' => 'completed',
                    'clicked_at' => now()->subDays(rand(1, 60)),
                    'registered_at' => now()->subDays(rand(0, 60)),
                    'created_at' => now()->subDays(rand(1, 60)),
                ]);
            }
        }

        // Suspicious users create rapid invites
        foreach ($this->suspiciousUsers as $user) {
            for ($i = 0; $i < min($user->invite_count, 10); $i++) {
                $referredUser = $allUsers[array_rand($allUsers)];

                if ($referredUser->id === $user->id) {
                    continue; // Skip self-referrals
                }

                InviteLog::create([
                    'referrer_id' => $user->id,
                    'referred_id' => $referredUser->id,
                    'ip_address' => $user->ip_address,
                    'device_fingerprint' => $user->device_fingerprint,
                    'status' => 'completed',
                    'clicked_at' => now()->subHours(rand(1, 48)),
                    'registered_at' => now()->subHours(rand(0, 48)),
                    'created_at' => now()->subHours(rand(1, 48)),
                ]);
            }
        }
    }

    /**
     * Generate business tasks
     */
    private function generateBusinessTasks(): void
    {
        $businessUsers = collect($this->trustUsers)
            ->filter(fn($u) => $u->user_type === 'business')
            ->merge(collect($this->normalUsers)->filter(fn($u) => $u->user_type === 'business'))
            ->all();

        if (empty($businessUsers)) {
            return;
        }

        $taskData = [
            [
                'title' => 'Invite 5 Friends',
                'description' => 'Invite at least 5 friends to earn rewards',
                'url' => 'app'
            ],
            [
                'title' => 'Mobile App Download',
                'description' => 'Download and install our mobile application',
                'url' => 'https://app-store.com/senetel'
            ],
            [
                'title' => 'Website Visit',
                'description' => 'Visit our main website and complete profile',
                'url' => 'https://senetel.com'
            ],
            [
                'title' => 'User Survey',
                'description' => 'Complete our platform experience survey',
                'url' => 'survey'
            ],
            [
                'title' => 'Registration Bonus',
                'description' => 'Register a new account and verify email',
                'url' => 'registration'
            ],
            [
                'title' => 'Share on Social Media',
                'description' => 'Share referral link on social platforms',
                'url' => 'social'
            ],
            [
                'title' => 'Join Community Forum',
                'description' => 'Join forum and introduce yourself',
                'url' => 'forum'
            ],
            [
                'title' => 'Complete Profile Setup',
                'description' => 'Complete all profile information fields',
                'url' => 'profile'
            ],
            [
                'title' => 'Network with Users',
                'description' => 'Connect with 5 other users on platform',
                'url' => 'network'
            ],
            [
                'title' => 'Boost Your Score',
                'description' => 'Complete 5 activities to boost score',
                'url' => 'activities'
            ],
        ];

        $types = ['app_download', 'website_visit', 'survey', 'registration', 'custom'];

        foreach ($taskData as $data) {
            $creator = $businessUsers[array_rand($businessUsers)];
            $type = $types[array_rand($types)];
            $targetUsers = rand(10, 100);
            $amountPerUser = rand(5, 50);

            BusinessTask::create([
                'user_id' => $creator->id,
                'title' => $data['title'],
                'description' => $data['description'],
                'type' => $type,
                'app_url' => ($type === 'app_download') ? 'https://app-store.com/senetel' : null,
                'website_url' => ($type === 'website_visit') ? 'https://senetel.com' : null,
                'amount_per_user' => $amountPerUser,
                'target_users' => $targetUsers,
                'total_budget' => $amountPerUser * $targetUsers,
                'total_spent' => 0,
                'completed_users' => 0,
                'status' => 'active',
                'starts_at' => now(),
                'ends_at' => now()->addDays(30),
                'created_at' => now()->subDays(rand(1, 30)),
            ]);
        }

        // Generate task submissions
        $allTasks = BusinessTask::all();

        foreach ($allTasks->take(5) as $task) {
            $submissionCount = rand(5, 20);

            for ($i = 0; $i < $submissionCount; $i++) {
                $earner = User::inRandomOrder()->where('user_type', 'earner')->first();

                if (!$earner) {
                    continue;
                }

                TaskSubmission::create([
                    'task_id' => $task->id,
                    'user_id' => $earner->id,
                    'status' => fake()->randomElement(['pending', 'verified', 'paid']),
                    'amount_earned' => $task->amount_per_user,
                    'submission_data' => [
                        'proof' => fake()->url(),
                        'timestamp' => now()->subDays(rand(1, 10))->toIso8601String(),
                    ],
                    'created_at' => now()->subDays(rand(1, 15)),
                ]);
            }
        }
    }

    /**
     * Generate wallet and reward data
     */
    private function generateWalletData(): void
    {
        foreach (array_merge($this->trustUsers, $this->normalUsers) as $user) {
            $wallet = $user->wallet;

            if (!$wallet) {
                continue;
            }

            // Generate rewards
            $rewardCount = rand(3, 15);

            for ($i = 0; $i < $rewardCount; $i++) {
                Reward::create([
                    'user_id' => $user->id,
                    'points' => rand(2, 10),
                    'type' => fake()->randomElement(['referral_reward', 'bonus_reward']),
                    'status' => fake()->randomElement(['pending', 'approved', 'claimed']),
                    'reason' => fake()->randomElement([
                        'Referral reward',
                        'Activity bonus',
                        'Milestone bonus',
                        'Engagement reward',
                    ]),
                    'created_at' => now()->subDays(rand(1, 60)),
                ]);
            }
        }
    }
}
