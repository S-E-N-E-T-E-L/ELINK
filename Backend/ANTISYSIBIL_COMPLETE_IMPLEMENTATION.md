# 🛡️ Anti-Sybil / Anti-Fake User Detection System

## Overview

The SENETEL Anti-Sybil Detection System is a comprehensive framework designed to identify and prevent fake users, bot accounts, referral farming, multi-account abuse, and reward farming within the platform.

---

## Architecture

### Core Components

#### 1. **Detection Services** (`app/Services/`)

| Service | Purpose |
|---------|---------|
| `InviteVelocityDetector.php` | Detects users inviting too many accounts in a short time window |
| `CircularReferralDetector.php` | Identifies referral loops and circular patterns (A→B→C→A) |
| `ClusterDetector.php` | Finds groups of accounts created together or closely related |
| `AccountAgeAnalyzer.php` | Analyzes account age vs. activity suspicious patterns |
| `IPAddressAnalyzer.php` | Detects multiple accounts from the same IP address |
| `DeviceFingerprintAnalyzer.php` | Identifies accounts sharing device fingerprints |
| `TrustScoreCalculator.php` | Computes overall trust score from all signals |
| `FraudActionHandler.php` | Applies automated actions based on trust score |
| `TrustService.php` | Main orchestration service |

#### 2. **Database Models** (`app/Models/`)

| Model | Purpose |
|-------|---------|
| `User` | Extended with fraud fields: `is_flagged`, `fraud_status`, `ip_address`, `device_fingerprint`, `invite_count`, `activity_score` |
| `UserTrustScore` | Stores calculated trust scores and status |
| `FraudFlag` | Individual fraud indicators and their metadata |
| `InviteLog` | Tracks all referral invitations |
| `DeviceFingerprint` | Device tracking and clustering |

#### 3. **Queue Jobs** (`app/Jobs/`)

| Job | Purpose |
|-----|---------|
| `CalculateTrustScoreJob.php` | Asynchronously calculates trust score for individual user |
| `BulkCalculateTrustScoresJob.php` | Batch recalculates stale scores (>24 hours) |
| `ApplyAutomatedFraudActionsJob.php` | Applies automated fraud actions based on score changes |

#### 4. **Observers** (`app/Observers/`)

| Observer | Purpose |
|----------|---------|
| `UserObserver.php` | Automatically triggers trust score calculation on user creation/updates |

#### 5. **Admin Interface** (`app/Http/Controllers/AdminFraudController.php`)

| Endpoint | Purpose |
|----------|---------|
| `/admin/fraud` | Main dashboard with statistics and recent flags |
| `/admin/fraud/suspicious-users` | List all suspicious/high-risk users |
| `/admin/fraud/users/{user}` | Detailed fraud analysis for specific user |
| `/admin/fraud/users/{user}/recalculate` | Force recalculate score |
| `/admin/fraud/users/{user}/whitelist` | Clear fraud flags (manual override) |
| `/admin/fraud/users/{user}/block` | Block user account |
| `/admin/fraud/flags` | View all fraud flags with filtering |
| `/admin/fraud/device-analysis` | Analyze device fingerprint clusters |
| `/admin/fraud/ip-analysis` | Analyze IP address clusters |

---

## Detection Signals

### 1. **Invite Velocity** ⚡

**What it detects:** Users sending referral invitations too quickly

**Rule:** 
- >10 invites within 5 minutes = SUSPICIOUS
- >20 invites within 5 minutes = CRITICAL

**Penalty:** 0-25 points (from trust score)

```php
// Example detection
$detector = app(InviteVelocityDetector::class);
$result = $detector->detect($user);
// Returns:
// [
//     'is_suspicious' => true,
//     'recent_invite_count' => 15,
//     'invites_per_minute' => 3.0,
//     'flag_created' => true
// ]
```

---

### 2. **Circular Referral Detection** 🔄

**What it detects:** Referral loops (A refers B, B refers C, C refers A)

**Rule:**
- Any cycle found in referral chain = SUSPICIOUS
- Multiple cycles = HIGH RISK

**Penalty:** 15-30 points

```php
// Detects:
// User A → User B → User C → User A (cycle!)
// Flags all users involved with 'CIRCULAR_REFERRAL'
```

**Metadata Stored:**
- `cycle_depth`: Length of the cycle
- `other_user_ids`: Users involved in the cycle
- `detected_at`: When cycle was detected

---

### 3. **Dense Referral Clusters** 🎯

**What it detects:** Groups of accounts created similarly referencing each other

**Rule:**
- 5+ accounts created within 1 hour all from same IP = SUSPICIOUS
- All accounts referring each other = HIGH RISK

**Penalty:** 5-20 points

---

### 4. **Account Age Analysis** 📅

**What it detects:** Very new accounts with unusual activity

**Rule:**
```
if account_age < 24 hours AND invites > 5 → SUSPICIOUS
if account_age < 1 hour AND invites > 2 → CRITICAL
```

**Bonus:** 0-25 points (for legitimate old accounts)

---

### 5. **IP Address Clustering** 📍

**What it detects:** Multiple accounts created from same IP address

**Rule:**
- 5+ accounts from same IP within 1 hour = SUSPICIOUS
- 10+ accounts from same IP = CRITICAL

**Penalty:** 5-15 points

**Exception:** Mail shared networks (offices, universities) are weighted less

---

### 6. **Device Fingerprint Clustering** 🖥️

**What it detects:** Multiple accounts from the same device

**Rule:**
- 5+ accounts with same device fingerprint = SUSPICIOUS
- 10+ accounts = CRITICAL

**Penalty:** 5-15 points

---

### 7. **Low Activity Pattern** ✅

**What it detects:** Accounts with minimal real activity besides invites

**Real Activity Indicators:**
- Profile updates
- Login frequency
- Task submissions/completions
- Wallet interactions
- Time spent in system

**Rule:**
```
if invites > 10 AND activity_score < 30 → SUSPICIOUS
if invites > 20 AND activity_score < 50 → CRITICAL
```

---

## Trust Score Calculation

### Formula

```
TrustScore = BaseScore + Bonuses - Penalties
           = 50 + AccountAgeBonus + ActivityBonus 
             - VelocityPenalty - ClusterPenalty - SybilPenalty 
             - IPPenalty - DevicePenalty
```

### Components

| Component | Range | Weight | Notes |
|-----------|-------|--------|-------|
| Base Score | N/A | 50 | Starting point for all users |
| Account Age Bonus | 0-25 | log(days) * 5 | Newer accounts score lower |
| Activity Bonus | 0-20 | activity/100 * 20 | Real engagement increases trust |
| Invite Velocity Penalty | 0-25 | velocity dependent | Aggressive inviting reduces trust |
| Cluster Risk Penalty | 0-20 | cluster_count dependent | Connected accounts reduce trust |
| Sybil Pattern Penalty | 0-30 | cycle_count dependent | Circular referrals heavily penalized |
| IP Address Penalty | 0-15 | accounts_per_ip | Multiple IPs on same account suspicious |
| Device Fingerprint Penalty | 0-15 | accounts_per_device | Device clustering penalized |

### Final Score Clamping

```php
$finalScore = max(0, min(100, $score)); // 0-100 range
```

---

## Trust Status Classification

| Status | Score | Meaning | Actions |
|--------|-------|---------|---------|
| **TRUSTED** | 80-100 | Low fraud risk | No restrictions |
| **NORMAL** | 50-79 | Standard user | Standard operations |
| **SUSPICIOUS** | 30-49 | Investigation needed | Flagged for review, restricted rewards |
| **HIGH_RISK** | 0-29 | Likely fraudulent | All privileges blocked |

---

## Automated Fraud Actions

### High Risk (Score < 30)

```php
// Automatic actions:
user->fraud_status = 'blocked';
user->is_flagged = true;

// Restrictions:
- ❌ Cannot claim rewards
- ❌ Cannot send referrals
- ❌ Account effectively frozen
- 📬 Admin notified
```

### Suspicious (Score 30-50)

```php
// Automatic actions:
user->fraud_status = 'pending_review';
user->is_flagged = true;

// Restrictions:
- ⚠️ Reward claims pending manual review
- ⚠️ Referral limits applied
- 📬 Admin flagged for investigation
```

### Normal (Score 50-80)

```php
// No automatic restrictions
// Standard monitoring continues
// May restore privileges if score improves
```

### Trusted (Score > 80)

```php
// All privileges granted
// May clear old fraud flags if time has passed
// Normal user experience
```

---

## Admin UI Features

### Dashboard (`/admin/fraud`)

- **Statistics Panel**
  - Total users
  - High risk users count
  - Suspicious users count
  - Active fraud flags count

- **Recent Fraud Flags Table**
  - Flag type and severity
  - User affected
  - Creation date

- **High Risk Users Table**
  - Trust score visualization
  - Account age
  - Number of risk flags
  - Quick access to detailed view

### Suspicious Users List (`/admin/fraud/suspicious-users`)

- **Filtering**
  - By status (suspicious, high_risk)
  - Search by email/name
  - Sort by score or recency

- **Pagination** (20 users per page)

- **Quick Actions** (view details)

### User Detail View (`/admin/fraud/users/{user}`)

- **Trust Score Card**
  - Large score display
  - Status badge
  - Score meter visualization
  - Last calculated timestamp

- **Account Information**
  - Type (earner/business)
  - Status (active/suspended/blocked)
  - Fraud status
  - Dates (created, last login)

- **Activity Metrics**
  - Invites sent
  - Activity score
  - IP address
  - Device fingerprint
  - Referrer (with link)

- **Active Fraud Flags**
  - Flag type and description
  - Severity level
  - Creation date
  - Resolve action

- **Invite Activity**
  - Recent invites table
  - Invited user details
  - Invite status

- **Related Accounts**
  - Same IP users
  - Same device users
  - Circular referral connections

### Admin Actions

**From any user detail view:**

- 🔄 **Recalculate Score** - Force immediate recalculation
- ✅ **Whitelist User** - Clear all fraud flags
- 🚫 **Block User** - Mark as high-risk, block all actions
- Resolve individual fraud flags

---

## Database Extensions

### `user_trust_scores` Table

```sql
CREATE TABLE user_trust_scores (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL UNIQUE,
    score INT DEFAULT 50,
    status ENUM('trusted','normal','suspicious','high_risk'),
    account_age_bonus DECIMAL(5,2),
    activity_bonus DECIMAL(5,2),
    invite_velocity_penalty DECIMAL(5,2),
    cluster_risk_penalty DECIMAL(5,2),
    sybil_pattern_penalty DECIMAL(5,2),
    risk_flags JSON,
    fraud_indicators JSON,
    last_calculated_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX (status),
    INDEX (last_calculated_at),
    INDEX (score)
);
```

### `fraud_flags` Table

```sql
CREATE TABLE fraud_flags (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    flag_type VARCHAR(50) NOT NULL,
    severity ENUM('low','medium','high','critical'),
    description TEXT,
    metadata JSON,
    status ENUM('active','resolved','false_positive'),
    resolved_at NULLABLE TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX (user_id),
    INDEX (status),
    INDEX (flag_type),
    UNIQUE (user_id, flag_type, status)
);
```

### `invite_logs` Table

```sql
CREATE TABLE invite_logs (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    referrer_id BIGINT NOT NULL,
    invited_user_id NULLABLE BIGINT,
    invited_email VARCHAR(255),
    status ENUM('pending','completed','failed'),
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (referrer_id) REFERENCES users(id),
    FOREIGN KEY (invited_user_id) REFERENCES users(id),
    INDEX (referrer_id),
    INDEX (status)
);
```

### `device_fingerprints` Table

```sql
CREATE TABLE device_fingerprints (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    user_id BIGINT NOT NULL,
    fingerprint_hash VARCHAR(255) UNIQUE,
    is_suspicious BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    
    FOREIGN KEY (user_id) REFERENCES users(id),
    INDEX (fingerprint_hash),
    INDEX (is_suspicious)
);
```

---

## Integration Points

### 1. Registration Flow

When a user registers, the `UserObserver` automatically triggers:

```php
// app/Observers/UserObserver.php
public function created(User $user): void {
    CalculateTrustScoreJob::dispatch($user->id); // Async calculation
}
```

This ensures every new user has a trust score calculated within seconds.

---

### 2. Reward Claim Prevention

Before any reward can be claimed:

```php
// app/Services/FraudActionHandler.php
public function canClaimReward(User $user): bool {
    if ($user->fraud_status === 'blocked') return false;
    if ($user->is_suspended) return false;
    
    $trustScore = UserTrustScore::where('user_id', $user->id)->first();
    if ($trustScore?->status === 'high_risk') return false;
    
    return true;
}
```

**Integration in RewardService:**

```php
// Before processing reward claim
if (!app(FraudActionHandler::class)->canClaimReward($user)) {
    throw new FraudException('User cannot claim rewards due to fraud detection');
}
```

---

### 3. Referral Prevention

Before creating a new referral:

```php
public function canMakeReferrals(User $user): bool {
    if ($user->fraud_status === 'blocked') return false;
    if ($user->is_suspended) return false;
    
    $trustScore = UserTrustScore::where('user_id', $user->id)->first();
    if ($trustScore?->status === 'high_risk') return false;
    
    return true;
}
```

---

### 4. Activity Tracking

Update activity score as users interact:

```php
// Track user actions
$user->increment('activity_score', $points);
$user->update(['last_login_at' => now()]);

// Trigger recalculation if activity changes significantly
if ($user->wasChanged('activity_score')) {
    CalculateTrustScoreJob::dispatch($user->id)->delay(now()->addSeconds(5));
}
```

---

## Performance Optimization

### Indexing Strategy

Database queries use these indexes for speed:

```sql
-- user_trust_scores indexes
INDEX (status) -- Filter by risk level
INDEX (last_calculated_at) -- Find stale scores
INDEX (score) -- Sort by trust

-- fraud_flags indexes
INDEX (user_id) -- Get user's flags
INDEX (status) -- Filter active flags
INDEX (flag_type) -- Group by flag type

-- invite_logs indexes
INDEX (referrer_id) -- Get user's invites
INDEX (status) -- Filter by invite status

-- device_fingerprints indexes
INDEX (fingerprint_hash) -- Find accounts with same device
INDEX (is_suspicious) -- Filter suspicious devices
```

### Queue Processing

Large operations use Laravel queues:

```php
// Bulk recalculation runs in background
BulkCalculateTrustScoresJob::dispatch();

// Individual score updates queue immediately
CalculateTrustScoreJob::dispatch($user->id);

// Fraud actions apply asynchronously
ApplyAutomatedFraudActionsJob::dispatch($user->id);
```

### Caching

Trust scores cached until next scheduled recalculation:

```php
// Scores recalculated every 24 hours or when triggered
$users_needing_recalc = $calculator->getUsersNeedingRecalculation(24);
```

---

## Monitoring & Alerts

### Admin Notifications

High-risk users trigger automatic notifications:

```php
// When score drops below 30
FraudFlag::create([...]);
// Email sent to admin@example.com
// Dashboard shows new flag immediately
```

### Metrics Dashboard

Admins can view:

- User distribution by trust score
- Fraud flag trends over time
- IP cluster formations
- Device fingerprint anomalies
- Top fraud flag types

---

## API Endpoints (Future)

### Get User Trust Status

```
GET /api/users/{user}/trust-status
Authorization: Bearer {token}

Response:
{
    "user_id": 123,
    "trust_score": 45,
    "status": "suspicious",
    "risk_flags": [
        "HIGH_INVITE_VELOCITY",
        "SAME_IP_CLUSTER"
    ],
    "can_claim_rewards": false,
    "can_make_referrals": true,
    "last_calculated_at": "2026-03-13T20:49:31Z"
}
```

---

## Testing the System

### Manual Testing

1. **Create test accounts:**
   ```bash
   php artisan tinker
   > $user = User::factory()->create();
   ```

2. **Trigger fraud detection:**
   ```php
   // Create multiple accounts from same IP
   for ($i = 0; $i < 6; $i++) {
       User::factory()->create(['ip_address' => '192.168.1.1']);
   }
   ```

3. **Check dashboard:**
   - Visit `/admin/fraud`
   - See high-risk users listed

---

## Common Issues & Solutions

### Issue: Score not calculating

**Solution:**
- Check queue is running: `php artisan queue:work`
- Manually trigger: `CalculateTrustScoreJob::dispatch($user->id)->now();`

### Issue: False positives (legitimate users flagged)

**Solution:**
- Whitelist from admin panel
- Adjust detection thresholds in service classes
- Add IP/device to whitelist exceptions

### Issue: High database load

**Solution:**
- Ensure indexes are created
- Use `BulkCalculateTrustScoresJob` instead of individual updates
- Increase queue workers

---

## Future Enhancements

- [ ] Machine learning model for pattern detection
- [ ] Email header analysis for account clustering
- [ ] Behavioral biometric analysis
- [ ] Integration with external fraud APIs
- [ ] Real-time alerts via Slack/email
- [ ] Admin API for programmatic access
- [ ] User appeals process
- [ ] Automated whitelist recovery

---

## References

- [SENETEL Architecture](/COMPLETE_SYSTEM_OVERVIEW.md)
- [Database Schema](/DATABASE_REFERENCE.md)
- [Admin Guide](/ADMIN_LOGIN_COMPLETE.md)
