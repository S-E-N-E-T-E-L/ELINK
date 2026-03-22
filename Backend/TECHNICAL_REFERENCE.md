# SENETEL TECHNICAL REFERENCE - COMPLETE SYSTEM OVERVIEW

**Generated**: March 11, 2026  
**Laravel Version**: 12.54.1  
**PHP Version**: 8.4.14  
**Database**: MySQL  

---

## PROJECT STRUCTURE

```
/home/alameen/SENETEL/
├── app/
│   ├── Models/
│   │   ├── User.php ...................... Core user entity
│   │   ├── Referral.php .................. Referral relationship tracking
│   │   ├── TrustScore.php ................ Trust scoring system
│   │   ├── Wallet.php .................... User wallet & balance
│   │   └── Reward.php .................... Reward transactions
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── ReferralController.php .... Referral link handling
│   │   │   ├── AnalyticsController.php .. Dashboard & stats
│   │   │   ├── RewardController.php ..... Reward management
│   │   │   └── Admin/AdminController.php  Admin panel
│   │   └── Middleware/
│   │       └── AdminMiddleware.php ....... Admin authorization
│   ├── Services/
│   │   ├── TrustService.php .............. Fraud detection & scoring
│   │   └── RewardService.php ............ Reward generation logic
│   ├── Observers/
│   │   └── ReferralObserver.php ......... Auto-reward generation
│   └── Providers/
│       └── AppServiceProvider.php ........ Observer registration
├── database/
│   ├── migrations/ ...................... 11 total migrations applied
│   ├── factories/
│   └── seeders/
├── routes/
│   ├── web.php .......................... 20+ routes configured
│   └── auth.php ......................... 6 authentication routes
├── resources/views/
│   ├── welcome.blade.php ................ Landing page
│   ├── auth/ ............................ Login/register pages
│   ├── layouts/
│   │   ├── app.blade.php ................ Main authenticated layout
│   │   └── guest.blade.php .............. Auth pages layout
│   ├── analytics/ ....................... Dashboard & network views
│   ├── rewards/ ......................... User reward pages
│   └── admin/ ........................... Admin panel pages
├── config/ .............................. Configuration files
├── storage/ ............................. Application logs & files
└── bootstrap/
    └── app.php .......................... Application bootstrap
```

---

## MODELS & RELATIONSHIPS

### User Model
```php
namespace App\Models;

class User extends Authenticatable {
    // Relationships
    public function referrals()           // One-to-many: users I referred
    public function referrer()            // One-to-one: who referred me
    public function trustScore()          // One-to-one: my trust score
    public function wallet()              // One-to-one: my wallet
    public function rewards()             // One-to-many: my rewards
    
    // Boot Events
    static::creating()                    // Generate referral_code
    static::created()                     // Create TrustScore & Wallet
    
    // Attributes
    $fillable = ['name', 'email', 'password']
    $hidden = ['password', 'remember_token']
}
```

### Referral Model
```php
class Referral extends Model {
    // Relationships
    public function referrer()            // User who referred
    public function referred()            // User who was referred
    
    // Attributes
    $fillable = [
        'referrer_id',
        'referred_id'
    ]
    
    // Additional columns
    ip_address                            // IP address of referral
    user_agent                            // Browser info
    is_suspicious                         // Fraud flag
}
```

### TrustScore Model
```php
class TrustScore extends Model {
    // Relationships
    public function user()                // Associated user
    
    // Attributes
    $fillable = [
        'user_id',
        'score',                          // 0-100
        'invite_count',                   // Total invites
        'valid_referrals',                // Non-fraudulent count
        'suspicious_count',               // Fraud incidents
        'is_flagged',                     // Manual flag
        'flags_reason',                   // Why flagged
        'last_invite_at'                  // Timestamp
    ]
    
    // Key Methods
    calculateScore(User)                  // 50 + (referrals × 5) - (fraud × 10)
    hasSuspiciousActivity()               // Check if flagged or suspicious
    getStatusBadge()                      // Return: excellent/good/fair/low/flagged
}
```

### Wallet Model
```php
class Wallet extends Model {
    // Relationships
    public function user()                // Associated user
    public function rewards()             // My rewards
    
    // Attributes
    $fillable = [
        'user_id',
        'balance',                        // Total earned points
        'claimed'                         // Already withdrawn points
    ]
    
    // Key Methods
    addPoints($points, $type)             // Award points
    claimPoints($points)                  // Withdraw points
    getAvailableBalance()                 // Return: balance - claimed
    getStats()                            // Return complete statistics
}
```

### Reward Model
```php
class Reward extends Model {
    // Relationships
    public function user()                // Who earned this reward
    
    // Attributes
    $fillable = [
        'user_id',
        'points',                         // Amount
        'type',                           // referral_reward|bonus_reward|claim_reward
        'status',                         // pending|approved|rejected|claimed
        'reason'                          // Explanation
    ]
    
    // Key Methods
    getTypeLabel()                        // 🎁 Referral Reward
    getStatusBadge()                      // ✅ Approved
    getStatusColor()                      // green, yellow, red, etc
}
```

---

## SERVICES

### TrustService

**Location**: `app/Services/TrustService.php`

```php
class TrustService {
    // Main Methods
    
    public function updateTrustScore(User $user)
        - Recalculate and update trust score
        - Called on each referral
        
    public function calculateScore(User $user): int
        - Formula: 50 + (referrals × 5) - (suspicious × 10)
        - Returns: 0-100
        
    public function checkSuspiciousActivity(User $user): array
        - Detection 1: >10 referrals in 10 minutes
        - Detection 2: >5 referrals from same IP
        - Detection 3: Multiple emails from same IP
        - Detection 4: Unusual user agent patterns
        - Returns: ['is_suspicious' => bool, 'warnings' => []]
        
    public function flagUserForSuspicion(User $user, array $warnings)
        - Set is_flagged = true
        - Store flags_reason
        - Apply penalty to score
        
    public function getAnalytics(User $user): array
        - Return trust score
        - Return invite count
        - Return valid referrals
        - Return suspicious count
}
```

### RewardService

**Location**: `app/Services/RewardService.php`

```php
class RewardService {
    // Main Methods
    
    public function generateRewardsForReferral(
        User $referrer, 
        User $referredUser
    ): bool
        - Award 2 points per valid referral
        - Validates: trust score > 40
        - Validates: not flagged
        - Prevents: duplicate within 60 seconds
        - Creates: Wallet + Reward record
        - Returns: success boolean
        
    public function checkAndGenerateMilestoneBonus(User $user): bool
        - Detect milestone at 5, 10, 15+ referrals
        - Award 10 bonus points
        - Prevent duplicate milestone rewards
        - Returns: success boolean
        
    public function getRewardStats(User $user): array
        - Return: total_earned, claimed, available, pending
        - Return: reward counts by type
        - Return: claim-eligible status
        
    public function getRewardHistory(User $user, $limit = 50): Collection
        - Return: paginated reward records
        - Format: with type labels & status badges
}
```

---

## CONTROLLERS

### ReferralController

```php
class ReferralController {
    
    public function registerReferral($code)
        - Find user by referral_code
        - Store referrer_id in session
        - Redirect to /register
        
    public function storeReferral($user)
        - Create Referral record
        - Capture IP & user agent
        - Clear referrer_id from session
        - [Called from RegisteredUserController]
}
```

### AnalyticsController

```php
class AnalyticsController {
    
    public function dashboard(Request $request)
        - Display: /dashboard
        - Return: trust score, invite count, valid referrals
        - Return: referral statistics
        
    public function network(Request $request)
        - Display: /analytics/network
        - List all referred users
        - Show referral dates & status
        
    public function trustScore(Request $request)
        - Display: /analytics/trust-score
        - Show trust score breakdown
        - Show fraud detection events
}
```

### RewardController

```php
class RewardController {
    
    public function index(Request $request)
        - Display: /rewards dashboard
        - Show: total earned, claimed, available, pending
        - Show: reward transaction history
        
    public function wallet(Request $request)
        - Display: /rewards/wallet
        - Show: balance display & claim interface
        - Show: quick-claim buttons (10, 20, 50 pts)
        - Show: transaction history
        
    public function claim(Request $request)
        - POST: /rewards/claim
        - Validate: points amount, balance, trust score
        - Process: wallet.claimPoints()
        - Return: JSON success/error
}
```

### AdminController

```php
class Admin\AdminController {
    
    public function index()
        - Display: /admin dashboard
        - Show: stats (users, rewards, pending, flagged)
        - Show: recent transactions
        
    public function users(Request $request)
        - Display: /admin/users
        - Search: name, email, referral_code
        - Filter: by trust score
        - Paginate: 20 per page
        
    public function userDetail(User $user)
        - Display: /admin/users/{user}
        - Show: user profile, trust score, wallet
        - Show: reward history
        - Action: flag/unflag user
        
    public function flagUser(Request $request, User $user)
        - POST: /admin/users/{user}/flag
        - Store: flag reason
        - Update: trust_score.is_flagged = true
        
    public function rewards(Request $request)
        - Display: /admin/rewards
        - Filter: by status, type
        - Paginate: list all rewards
        - Action: approve/reject buttons
        
    public function approveReward(Reward $reward)
        - POST: /admin/rewards/{reward}/approve
        - Update: reward.status = 'approved'
        
    public function rejectReward(Request $request, Reward $reward)
        - POST: /admin/rewards/{reward}/reject
        - Store: rejection reason
        - Update: reward.status = 'rejected'
        
    public function analytics()
        - Display: /admin/analytics
        - Show: rewards by type, trust distribution
        - Show: signup trends, system status
}
```

---

## ROUTES CONFIGURATION

**File**: `routes/web.php`

```php
// Public
GET     /                           → welcome.blade.php
GET     /ref/{code}                 → ReferralController@registerReferral

// Authentication (from auth.php)
GET/POST /login                     → Login
GET/POST /register                  → Register
POST    /logout                     → Logout

// Protected (auth middleware)
GET     /dashboard                  → AnalyticsController@dashboard
GET     /analytics                  → AnalyticsController@dashboard
GET     /analytics/network          → AnalyticsController@network
GET     /analytics/trust-score      → AnalyticsController@trustScore

GET     /rewards                    → RewardController@index
GET     /rewards/wallet             → RewardController@wallet
POST    /rewards/claim              → RewardController@claim

// Admin (auth + admin middleware)
GET     /admin                      → AdminController@index
GET     /admin/users                → AdminController@users
GET     /admin/users/{user}         → AdminController@userDetail
POST    /admin/users/{user}/flag    → AdminController@flagUser
POST    /admin/users/{user}/unflag  → AdminController@unflagUser
GET     /admin/rewards              → AdminController@rewards
POST    /admin/rewards/{reward}/approve  → AdminController@approveReward
POST    /admin/rewards/{reward}/reject   → AdminController@rejectReward
GET     /admin/analytics            → AdminController@analytics
```

---

## DATABASE SCHEMA

### Users Table
```sql
CREATE TABLE users (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255),
    email VARCHAR(255) UNIQUE,
    email_verified_at TIMESTAMP NULL,
    password VARCHAR(255),
    referral_code VARCHAR(8) UNIQUE,        -- NEW: Phase 1
    remember_token VARCHAR(100),
    created_at TIMESTAMP,
    updated_at TIMESTAMP
);
```

### Referrals Table
```sql
CREATE TABLE referrals (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    referrer_id BIGINT UNSIGNED,            -- FK to users
    referred_id BIGINT UNSIGNED,            -- FK to users
    ip_address VARCHAR(255),                -- Phase 2: Fraud detection
    user_agent VARCHAR(255),                -- Phase 2: Fraud detection
    is_suspicious BOOLEAN DEFAULT FALSE,    -- Phase 2: Fraud flag
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (referrer_id) REFERENCES users(id) ON DELETE CASCADE,
    FOREIGN KEY (referred_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (referrer_id),
    INDEX (referred_id),
    INDEX (is_suspicious)
);
```

### Trust Scores Table
```sql
CREATE TABLE trust_scores (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED UNIQUE,         -- FK to users
    score INT DEFAULT 50,                   -- 0-100 range
    invite_count INT DEFAULT 0,             -- Total invites
    valid_referrals INT DEFAULT 0,          -- Non-fraudulent
    suspicious_count INT DEFAULT 0,         -- Fraud incidents
    is_flagged BOOLEAN DEFAULT FALSE,       -- Manual review flag
    flags_reason TEXT,                      -- Why flagged
    last_invite_at TIMESTAMP NULL,          -- Last referral timestamp
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (score),
    INDEX (is_flagged)
);
```

### Wallets Table
```sql
CREATE TABLE wallets (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED UNIQUE,         -- FK to users (one-to-one)
    balance BIGINT UNSIGNED DEFAULT 0,      -- Total earned points
    claimed BIGINT UNSIGNED DEFAULT 0,      -- Already withdrawn points
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (balance)
);
```

### Rewards Table
```sql
CREATE TABLE rewards (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT UNSIGNED,                -- FK to users
    points BIGINT UNSIGNED,                 -- Amount
    type ENUM(                              -- Reward category
        'referral_reward',                  -- 2 pts per referral
        'bonus_reward',                     -- 10 pts per milestone
        'claim_reward'                      -- Claiming record
    ) DEFAULT 'referral_reward',
    status ENUM(                            -- Reward state
        'pending',                          -- Waiting approval
        'approved',                         -- Approved by admin
        'rejected',                         -- Rejected by admin
        'claimed'                           -- User claimed it
    ) DEFAULT 'pending',
    reason VARCHAR(255),                    -- Explanation
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
    INDEX (user_id, status),
    INDEX (type, status),
    INDEX (created_at)
);
```

---

## MIDDLEWARE

### AdminMiddleware

**Location**: `app/Http/Middleware/AdminMiddleware.php`

```php
class AdminMiddleware {
    public function handle(Request $request, Closure $next): Response {
        // Only allow user with ID === 1
        // In production, extend to check is_admin column
        
        if (!$request->user() || $request->user()->id !== 1) {
            abort(403, 'Unauthorized access to admin panel');
        }
        
        return $next($request);
    }
}
```

**Usage**: All admin routes protected with `middleware(['auth', 'admin'])`

---

## OBSERVERS

### ReferralObserver

**Location**: `app/Observers/ReferralObserver.php`

```php
class ReferralObserver {
    public function __construct(
        private TrustService $trustService,
        private RewardService $rewardService
    ) {}
    
    public function created(Referral $referral): void {
        // 1. Update last_invite_at timestamp
        $referrer = $referral->referrer;
        if ($referrer && $referrer->trustScore) {
            $referrer->trustScore->update(['last_invite_at' => now()]);
        }
        
        // 2. Check for suspicious activity
        $this->validateAndUpdateTrust($referral);
        
        // 3. Generate rewards automatically
        $this->rewardService->generateRewardsForReferral(
            $referral->referrer,
            $referral->referred
        );
        
        // 4. Check for milestone bonus
        $this->rewardService->checkAndGenerateMilestoneBonus(
            $referral->referrer
        );
    }
    
    public function updated(Referral $referral): void {
        if ($referral->isDirty('is_suspicious')) {
            $this->trustService->updateTrustScore($referral->referrer);
        }
    }
}
```

**Registration**: In `AppServiceProvider::boot()`

```php
Referral::observe(ReferralObserver::class);
```

---

## MIGRATIONS

**All 11 migrations applied**:

```
[1] 0001_01_01_000000_create_users_table
[1] 0001_01_01_000001_create_cache_table
[1] 0001_01_01_000002_create_jobs_table
[2] 2026_03_11_085159_create_referrals_table
[3] 2026_03_11_085418_add_referral_code_to_users_table
[3] 2026_03_11_120000_create_trust_scores_table
[4] 2026_03_11_120001_add_tracking_to_referrals_table
[5] 2026_03_11_110000_add_referral_code_column_to_users_table
[5] 2026_03_11_130000_recreate_referrals_table
[6] 2026_03_11_140000_create_wallets_table
[6] 2026_03_11_140100_create_rewards_table
```

---

## KEY ALGORITHMS

### Trust Score Calculation

```
Base Score = 50
Invite Bonus = Number of referrals × 5
Suspicious Penalty = Number of suspicious flags × 10

Final Score = MIN(100, MAX(0, Base + Bonus - Penalty))

Example:
User with 3 valid referrals, 0 suspicious activities:
= MIN(100, MAX(0, 50 + (3 × 5) - (0 × 10)))
= MIN(100, MAX(0, 65))
= 65 ✓ (Fair)
```

### Reward Generation Rules

```
Per Referral: 2 points
- Condition: Referrer trust score > 40
- Condition: Referrer not flagged
- Prevention: 60-second cooldown

Milestone Bonus: 10 points every 5 referrals
- Milestone 1: 5 referrals → 10 points
- Milestone 2: 10 referrals → 10 points
- Milestone 3: 15 referrals → 10 points
- Prevention: Only once per milestone
```

### Available Balance Calculation

```
Available Balance = Wallet.balance - Wallet.claimed

Example:
User earned 10 points, claimed 3:
Available = 10 - 3 = 7 points
```

---

## EVENT FLOW

### Referral Creation Flow

```
1. User clicks /ref/{code}
   ↓
2. ReferralController::registerReferral()
   - Finds referrer user
   - Stores referrer_id in session
   - Redirects to /register

3. Friend fills registration form
   ↓
4. RegisteredUserController::store()
   - Creates new User record
   - Calls ReferralController::storeReferral()
   - Creates Referral record
   - [User::created() event fires]

5. User::created() event
   ↓
6. Creates TrustScore (score: 50)
7. Creates Wallet (balance: 0)

8. Referral is now in database
   ↓
9. ReferralObserver::created() fires
   ↓
10. Updates referrer's last_invite_at
11. Checks for suspicious activity
12. RewardService::generateRewardsForReferral()
    - Validates trust score > 40
    - Validates not flagged
    - Creates Reward (2 points)
    - Updates Wallet.balance += 2

13. RewardService::checkAndGenerateMilestoneBonus()
    - Checks if 5, 10, 15... referrals
    - If yes, creates Reward (10 points)
    - Updates Wallet.balance += 10

14. Both users' trust scores updated
    ↓
15. Referrer can view /rewards to claim
```

---

## TESTING CHECKLIST

### Phase 1: Referral System
- [ ] Register user A
- [ ] Verify referral_code generated
- [ ] Copy referral link
- [ ] Register user B with referral link
- [ ] Verify referral recorded
- [ ] View /analytics/network to see referral

### Phase 2: Trust & Analytics
- [ ] User A views /dashboard
- [ ] Verify trust score: 55 (50 + 1×5)
- [ ] Verify invite count: 1
- [ ] Verify status badge: Fair
- [ ] Create 10 users from same IP
- [ ] Verify suspicious activity flagged

### Phase 3: Rewards & Admin
- [ ] User A views /rewards
- [ ] Verify 2 points earned
- [ ] User A views /rewards/wallet
- [ ] Verify available balance: 2
- [ ] User A claims 2 points
- [ ] Admin views /admin/rewards
- [ ] Verify claim transaction appears
- [ ] Admin approves claim

---

## DEPLOYMENT COMMANDS

```bash
# Clear caches
php artisan cache:clear
php artisan config:clear

# Run migrations
php artisan migrate

# Create storage symlink
php artisan storage:link

# Start development server
php artisan serve

# Start production server (with supervisor)
# Edit: config/supervisor.conf
# Run: supervisorctl restart laravel-worker
```

---

## COMMON QUERIES

### Get user trust score
```php
$user->trustScore->score  // 0-100
```

### Get user wallet balance
```php
$user->wallet->getAvailableBalance()  // balance - claimed
```

### Get user's referrals
```php
$user->referrals()->with('referred')->get()
```

### Get user's rewards
```php
$user->rewards()->where('status', 'approved')->sum('points')
```

### Flag user for suspicious activity
```php
$user->trustScore->update([
    'is_flagged' => true,
    'flags_reason' => 'Multiple IP addresses detected'
]);
```

---

**Document Complete** ✅
