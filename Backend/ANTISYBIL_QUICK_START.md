# 🚀 Quick Start: Anti-Sybil System

## What You Now Have

A **production-ready fraud detection system** that automatically:
- 🚨 **Detects** fake users and bots
- 🚫 **Blocks** fraudulent reward claims
- 🔍 **Monitors** referral farming patterns
- ⚠️ **Flags** suspicious accounts for admin review
- ✅ **Whitelists** legitimate users

---

## Getting Started

### 1. Start the Queue Worker

```bash
php artisan queue:work
```

This processes background jobs that calculate trust scores and apply fraud actions.

### 2. Access Admin Dashboard

```
Visit: http://yoursite.com/admin/fraud
Login as admin
```

You'll see:
- 📊 Live statistics
- 🚩 Recent fraud flags
- 👥 High-risk users

### 3. View Suspicious Users

```
/admin/fraud/suspicious-users
```

Search, filter, and sort users by trust score.

### 4. Inspect User Details

```
/admin/fraud/users/{USER_ID}
```

See:
- Trust score breakdown
- All fraud flags
- Invite history
- Related accounts (same IP/device)
- Action buttons

---

## How It Works

### For New Users

```
User registers
    ↓
UserObserver@created triggered
    ↓
CalculateTrustScoreJob queued
    ↓
Score calculated in background
    ↓
User can claim rewards (if score > 30)
```

### For Suspicious Activity

```
User invites 20 people in 5 minutes
    ↓
InviteVelocityDetector flags it
    ↓
Trust score drops to 25
    ↓
FraudActionHandler blocks rewards
    ↓
Admin sees flag in /admin/fraud
    ↓
Admin can whitelist or block
```

---

## Admin Actions

### View Dashboard Statistics

```
/admin/fraud
Shows:
- Total users: 1,234
- High risk: 23
- Suspicious: 45
- Active flags: 68
```

### Search for Suspicious Users

```
/admin/fraud/suspicious-users?search=john@example.com&status=high_risk
```

### Inspect a User

```
/admin/fraud/users/123

See:
• Trust Score: 25/100 (High Risk)
• Account: Created 2 hours ago
• Invites: 50 sent
• Flags: HIGH_INVITE_VELOCITY, SAME_IP_CLUSTER
• Related Accounts: 8 accounts from same IP
```

### Take Action

**Whitelist (Clear fraud flags):**
- Button: "✅ Whitelist"
- Effect: Reset fraud_status, remove flags

**Block Account:**
- Button: "🚫 Block"
- Effect: Set status to high_risk, disable rewards

**Recalculate Score:**
- Button: "🔄 Recalculate Score"
- Effect: Force immediate recalculation

---

## Trust Score Explained

### Score Breakdown

```
Base Score: 50 points

+ Account Age Bonus (0-25)
  = +5 for 1 month old
  = +15 for 6 months old
  = +25 for 1+ year old

+ Activity Bonus (0-20)
  = Based on logins, profile updates, task completions
  = High activity = higher score

- Invite Velocity Penalty (0-25)
  = -5 for 5 invites/minute
  = -25 for 10+ invites/minute

- Cluster Risk Penalty (0-20)
  = Accounts created from same IP/device

- Sybil Pattern Penalty (0-30)
  = Circular referrals (A→B→C→A)

Final Score: 0-100 (clamped)
```

### Status Levels

| Score | Status | Rewards | Referrals |
|-------|--------|---------|-----------|
| > 80 | ✅ Trusted | ✓ Full | ✓ Full |
| 50-80 | ◆ Normal | ✓ Full | ✓ Full |
| 30-50 | ⚠️ Suspicious | ⚠️ Pending review | ⚠️ Limited |
| < 30 | 🚨 High Risk | ❌ Blocked | ❌ Blocked |

---

## Key Commands

### Calculate Scores for All Users

```bash
php artisan tinker

> app(BulkCalculateTrustScoresJob::class)->handle();
# Recalculates all stale scores (>24 hours old)
```

### Force Recalculate One User

```bash
> app(CalculateTrustScoreJob::class, ['userId' => 123])->handle();
```

### Get High-Risk Users

```bash
> $users = app(TrustScoreCalculator::class)->getHighRiskUsers();
> $users->map(fn($u) => $u->email);
```

### Check Reward Eligibility

```bash
> $user = User::find(123);
> app(FraudActionHandler::class)->canClaimReward($user);
# Returns: true or false
```

---

## Database Tables

### user_trust_scores
Stores calculated scores.
```sql
SELECT * FROM user_trust_scores 
WHERE status = 'high_risk' 
ORDER BY score ASC;
```

### fraud_flags
Individual fraud indicators.
```sql
SELECT * FROM fraud_flags 
WHERE user_id = 123 AND status = 'active';
```

### invite_logs
Referral history.
```sql
SELECT * FROM invite_logs 
WHERE referrer_id = 123 
ORDER BY created_at DESC;
```

---

## Configuration

### Queue Connection

**Default:** sync (synchronous)  
**Recommended:** database or redis

To change: `.env`
```
QUEUE_CONNECTION=database
# or
QUEUE_CONNECTION=redis
```

### Schedule Recalculation

**File:** `app/Console/Kernel.php`

```php
protected function schedule(Schedule $schedule)
{
    $schedule->job(new BulkCalculateTrustScoresJob(24))
        ->dailyAt('02:00');
}
```

Then run:
```bash
php artisan schedule:work
```

---

## Monitoring Fraud

### Daily Briefing

```bash
# View high-risk users
php artisan tinker
> User::whereHas('userTrustScore', function($q) {
    $q->where('status', 'high_risk');
})->count();
# Result: 23 users

# Get recent flags
> FraudFlag::where('status', 'active')
    ->latest()->limit(10)->get();
```

### Set Up Dashboard Alerts

Customize `/admin/fraud/index.blade.php` to send notifications:

```php
// When high-risk users exceed threshold
if ($highRiskUsers > 50) {
    Mail::send(...); // Send alert to admin
}
```

---

## Integration Points

### Prevent Reward Claims

**In your EarnerDashboardController:**

```php
use App\Services\FraudActionHandler;

public function requestCashout(Request $request)
{
    $user = auth()->user();
    
    // Check fraud status
    $fraudHandler = app(FraudActionHandler::class);
    if (!$fraudHandler->canClaimReward($user)) {
        return response()->json([
            'error' => 'Your account is flagged for fraud detection'
        ], 403);
    }
    
    // Process cashout...
}
```

### Prevent Referrals

**In your ReferralController:**

```php
use App\Services\FraudActionHandler;

public function storeReferral(Request $request)
{
    $user = auth()->user();
    
    $fraudHandler = app(FraudActionHandler::class);
    if (!$fraudHandler->canMakeReferrals($user)) {
        abort(403, 'Cannot make referrals');
    }
    
    // Create referral...
}
```

---

## Common Scenarios

### Scenario 1: New User Registers

```
User: john@example.com
Time: 2024-03-13 20:45

1. Registration processed
2. UserObserver@created fires
3. CalculateTrustScoreJob queued
4. ~1 second later: Score calculated
   - Account age: 0 hours = 0 bonus
   - Activity: 0 = 0 bonus
   - Invites: 0 = 0 penalty
   - Result: 50/100 (NORMAL)
5. User can claim rewards ✓
```

### Scenario 2: Rapid Inviting

```
User: fraud@example.com
Time: 2024-03-13 21:00

1. Creates 25 new accounts from same IP
2. Tries to invite 15 in 5 minutes
3. InviteVelocityDetector: FLAGGED
4. CircularReferralDetector: Finds cycle A→B→C→A = FLAGGED
5. IPAddressAnalyzer: 25 accounts same IP = FLAGGED
6. TrustScoreCalculator runs:
   - Base: 50
   - Velocity penalty: -25
   - Cluster penalty: -20
   - Sybil penalty: -30
   - Result: -25 → CLAMPED TO 0
7. Status: HIGH_RISK
8. FraudActionHandler:
   - Sets fraud_status = 'blocked'
   - User cannot claim rewards ❌
   - All referrals disabled ❌
9. Admin sees flag in dashboard
```

### Scenario 3: Admin Whitelist

```
User: legitimate@example.com
Status: Currently HIGH_RISK (wrongly flagged)

Admin Steps:
1. Navigate to /admin/fraud/users/456
2. Review trust score breakdown
3. See fraud flags
4. Click "✅ Whitelist" button
5. System:
   - Sets fraud_status = 'clean'
   - Deactivates all fraud flags
   - Resets is_flagged = false
   - User can claim rewards again ✓
```

---

## Performance Tips

### For 100k+ Users

1. **Use Redis queue** (not database):
   ```
   QUEUE_CONNECTION=redis
   ```

2. **Run multiple workers**:
   ```bash
   supervisord -c /etc/supervisor/conf.d/laravel.conf
   # Configure in config/queue.php
   ```

3. **Schedule bulk recalc** during off-peak:
   ```php
   $schedule->job(new BulkCalculateTrustScoresJob(24))
       ->dailyAt('02:00'); // 2 AM
   ```

4. **Index fraud_flags table**:
   ```sql
   ALTER TABLE fraud_flags 
   ADD INDEX idx_user_status (user_id, status),
   ADD INDEX idx_type (flag_type);
   ```

---

## Files Created/Modified

### Files Created
- ✅ `app/Jobs/CalculateTrustScoreJob.php`
- ✅ `app/Jobs/BulkCalculateTrustScoresJob.php`
- ✅ `app/Jobs/ApplyAutomatedFraudActionsJob.php`
- ✅ `app/Services/FraudActionHandler.php`
- ✅ `app/Observers/UserObserver.php`
- ✅ `resources/views/admin/fraud/index.blade.php`
- ✅ `resources/views/admin/fraud/suspicious-users.blade.php`
- ✅ `resources/views/admin/fraud/user-details.blade.php`
- ✅ `ANTISYBIL_COMPLETE_IMPLEMENTATION.md`
- ✅ `ANTISYBIL_IMPLEMENTATION_COMPLETE.md`

### Files Modified
- ✅ `app/Services/RewardService.php` - Added fraud checks
- ✅ `app/Providers/AppServiceProvider.php` - Registered UserObserver

---

## Test It Out

### Step 1: Start queue worker

```bash
php artisan queue:work
```

### Step 2: Create test account

```bash
php artisan tinker

> $user = User::factory()->create([
    'email' => 'test@example.com',
    'ip_address' => '192.168.1.1'
  ]);
```

### Step 3: Check score

```bash
> $score = app(TrustScoreCalculator::class)->calculate($user);
> echo "Score: {$score->score}, Status: {$score->status}";
# Output: Score: 50, Status: normal
```

### Step 4: View in dashboard

```
Visit: http://localhost:8000/admin/fraud
See your test user in the list
```

---

## Need Help?

**Full Documentation:**  
Read `ANTISYBIL_COMPLETE_IMPLEMENTATION.md` for:
- Complete API reference
- Database schema details
- Advanced integration examples
- Troubleshooting guide

**Quick Reference:**
- Admin routes: `/admin/fraud/*`
- Key service: `FraudActionHandler`
- Trust calculator: `TrustScoreCalculator`
- Jobs: `CalculateTrustScoreJob`, `BulkCalculateTrustScoresJob`

**Support Files:**
- `ADMIN_LOGIN_COMPLETE.md` - Admin system info
- `COMPLETE_SYSTEM_OVERVIEW.md` - System architecture
- `README.md` - General setup

---

## Summary

✅ **System is production-ready**

You now have:
- 🛡️ Full fraud detection system
- 📊 Admin dashboard to monitor abuse
- 🚫 Automatic blocking of fake accounts
- 💰 Reward protection (prevents fraud payouts)
- 📊 Trust scoring (0-100 range)
- 🔧 Easy admin controls

**Start using it:**
1. Run queue worker: `php artisan queue:work`
2. Visit admin: `/admin/fraud`
3. Monitor users and take action

Enjoy your fraud-free platform! 🎉
