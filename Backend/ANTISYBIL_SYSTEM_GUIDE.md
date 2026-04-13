# Anti-Sybil Detection System - SENETEL Platform

## Overview

This comprehensive anti-fraud and anti-sybil detection system is designed to detect and prevent:
- **Fake accounts** (multiple accounts controlled by same person)
- **Referral farming** (abnormally high referral velocity)
- **Bot accounts** (automated account creation from single IP/device)
- **Multi-accounting abuse** (same device/IP creating multiple accounts)
- **Circular referrals** (A→B→C→A reward farming loops)
- **Reward farming** (low real activity, high referral claims)

## Architecture

### Core Components

#### 1. **Database Layer** (5 Migrations)

```
user_trust_scores          - Stores calculated trust scores (0-100)
fraud_flags               - Tracks specific fraud indicators
invite_logs              - Logs all referral invitations
device_fingerprints      - Tracks device identities
users (extended)         - Added 7 new fraud detection columns
```

#### 2. **Models** (4 Eloquent Models)

- **UserTrustScore**: Trust score entity with status tracking
- **FraudFlag**: Individual fraud flag with severity levels
- **InviteLog**: Referral invitation logging
- **DeviceFingerprint**: Device tracking and clustering

#### 3. **Detection Services** (6 Specialized Services)

Each service detects a specific fraud pattern:

1. **InviteVelocityDetector**
   - Detects: >10 invites in 5 minutes
   - Penalty: Up to 25 points
   - Flag Type: `HIGH_INVITE_VELOCITY`

2. **CircularReferralDetector**
   - Detects: A→B→C→A patterns
   - Penalty: Up to 30 points
   - Flag Type: `CIRCULAR_REFERRAL`

3. **ClusterDetector**
   - Detects: 5+ accounts from same IP/device
   - Penalty: Up to 20 points
   - Flag Type: `DENSE_CLUSTER`

4. **AccountAgeAnalyzer**
   - Detects: Brand new accounts with high referral activity
   - Threshold: <7 days old with >5 referrals
   - Flag Type: `LOW_ACCOUNT_AGE_HIGH_ACTIVITY`

5. **IPAddressAnalyzer**
   - Detects: 5+ accounts from same IP
   - Penalty: Up to 15 points
   - Flag Type: `SAME_IP_CLUSTER`

6. **DeviceFingerprintAnalyzer**
   - Detects: 5+ accounts from same device
   - Penalty: Up to 15 points
   - Flag Type: `SAME_DEVICE_FINGERPRINT`

#### 4. **Main Calculation Engine**

**TrustScoreCalculator Service**

```
Trust Score = Base (50) + Bonuses - Penalties

Bonuses (0-45 max):
  + Account Age Bonus (0-25): log(days) * 5
  + Activity Bonus (0-20): Profile completeness, login frequency

Penalties (0-95 max):
  - Invite Velocity Penalty (0-25): (invites_per_hour) * 3
  - Cluster Risk Penalty (0-20): cluster_density
  - Sybil Pattern Penalty (0-30): Circular referrals detected
  - IP Address Penalty (0-15): Accounts from same IP
  - Device Penalty (0-15): Accounts from same device

Final Score: 0-100
Status:
  > 80: TRUSTED
  50-80: NORMAL
  30-50: SUSPICIOUS
  < 30: HIGH_RISK
```

## Usage

### Admin Interface Routes

```
GET    /admin/fraud                    - Fraud detection dashboard
GET    /admin/fraud/suspicious-users   - List suspicious users
GET    /admin/fraud/users/{id}         - User fraud analysis
POST   /admin/fraud/users/{id}/recalculate
POST   /admin/fraud/users/{id}/whitelist
POST   /admin/fraud/users/{id}/block
GET    /admin/fraud/flags              - All fraud flags
PUT    /admin/fraud/flags/{id}/resolve
GET    /admin/fraud/device-analysis    - Device clustering analysis
GET    /admin/fraud/ip-analysis        - IP clustering analysis
POST   /admin/fraud/bulk-recalculate   - Recalculate all scores
```

### Artisan Commands

#### Calculate Trust Scores
```bash
# All users
php artisan fraud:calculate-trust-scores --all

# Specific users
php artisan fraud:calculate-trust-scores --users=1,2,3

# Only stale scores (>24 hours old)
php artisan fraud:calculate-trust-scores --stale

# Custom chunk size
php artisan fraud:calculate-trust-scores --all --chunk=500
```

#### Detect Fraud Patterns
```bash
# All detection types
php artisan fraud:detect-patterns --detection=all

# Specific detection
php artisan fraud:detect-patterns --detection=velocity
php artisan fraud:detect-patterns --detection=circular
php artisan fraud:detect-patterns --detection=cluster
php artisan fraud:detect-patterns --detection=account-age
php artisan fraud:detect-patterns --detection=ip
php artisan fraud:detect-patterns --detection=device

# Limit users checked
php artisan fraud:detect-patterns --limit=500

# Only recent activity
php artisan fraud:detect-patterns --recent
```

### Programmatic Usage

#### Calculate Trust Score for Single User

```php
use App\Services\TrustScoreCalculator;

$calculator = app(TrustScoreCalculator::class);
$trustScore = $calculator->calculate($user);

// Access score
echo $trustScore->score;        // 0-100
echo $trustScore->status;       // trusted|normal|suspicious|high_risk
echo $trustScore->risk_flags;   // Array of active flags
```

#### Detect Specific Fraud Pattern

```php
use App\Services\InviteVelocityDetector;

$detector = app(InviteVelocityDetector::class);
$result = $detector->detect($user);

if ($result['is_suspicious']) {
    echo "User created " . $result['recent_invite_count'] . " invites in 5 minutes";
}
```

#### Get Fraud Flags for User

```php
$activeFlags = $user->fraudFlags()
    ->where('status', 'active')
    ->get();

foreach ($activeFlags as $flag) {
    echo $flag->flag_type . ": " . $flag->severity;
}
```

## Database Schema

### user_trust_scores
```
id                    - Primary key
user_id              - Foreign key to users
score                - 0-100 trust score
status               - trusted|normal|suspicious|high_risk
account_age_bonus    - Calculated bonus
activity_bonus       - Calculated bonus
invite_velocity_penalty
cluster_risk_penalty
sybil_pattern_penalty
risk_flags           - JSON array of active flags
fraud_indicators     - JSON object with detection results
last_calculated_at   - Timestamp of last calculation
```

### fraud_flags
```
id
user_id
flag_type           - One of 10 fraud flag types
severity            - low|medium|high|critical
description
metadata            - JSON with detection details
status              - active|resolved|false_positive
resolved_at
```

### invite_logs
```
id
referrer_id         - User making the invite
referred_id         - User being invited
invite_code
clicked_at
registered_at
ip_address          - IP at time of invite
user_agent
device_fingerprint
status              - pending|completed|fraud
```

### device_fingerprints
```
id
user_id
fingerprint_hash    - SHA256 hash of device signature
fingerprint_data    - JSON with device details
user_agent
ip_address
device_type         - mobile|desktop|tablet
browser
os
device_count        - Count of accounts sharing this fingerprint
is_suspicious       - Boolean flag
```

## Fraud Flag Types

1. **HIGH_INVITE_VELOCITY** - Too many invites in short time
2. **CIRCULAR_REFERRAL** - Part of A→B→C→A loop
3. **DENSE_CLUSTER** - 5+ accounts from same IP/device
4. **LOW_ACCOUNT_AGE_HIGH_ACTIVITY** - New account with high referral activity
5. **SAME_IP_CLUSTER** - 5+ accounts from same IP
6. **SAME_DEVICE_FINGERPRINT** - 5+ accounts from same device
7. **LOW_ACTIVITY_HIGH_INVITES** - High referrals but low real activity
8. **SUSPICIOUS_LOGIN_PATTERN** - Unusual login patterns
9. **REWARD_FARMING_ATTEMPT** - Suspicious reward claim patterns
10. **MULTIPLE_ACCOUNT_DETECTION** - Multiple accounts per person

## Integration Points

### Automatic Triggers

The system automatically triggers when:

1. **User Registration**
   - Creates initial UserTrustScore (score 50)
   - Records IP address and device fingerprint

2. **Referral Created**
   - Logs invite to invite_logs table
   - Runs velocity detection on referrer
   - Recalculates referrer trust score
   - Creates fraud flags if needed

3. **Daily Background Job** (via scheduler)
   - Recalculates scores for all users
   - Detects new fraud patterns
   - Updates device clustering metrics

### ReferralObserver Hook

The `ReferralObserver` automatically:
- Logs each invite with IP/device context
- Detects velocity anomalies
- Updates trust scores
- Flags suspicious patterns

### Admin Actions

Admin can:
- Whitelist users (set score to 100, status trusted)
- Block users (set score to 0, status high_risk)
- Resolve fraud flags (mark as resolved)
- Mark false positives
- Manually recalculate scores
- Run bulk recalculation

## Performance Considerations

### Indexing

All tables have indexes on:
- user_id (frequent lookups)
- status (filtering)
- created_at (time-based queries)
- Composite indexes for common queries

### Optimization Tips

1. **Batch Processing**: Use `bulkCalculate()` during off-peak hours
2. **Chunking**: Process users in chunks (default 100)
3. **Stale Scores**: Only recalculate scores >24 hours old
4. **Database**: Ensure MySQL 8.0+ for JSON performance

### Scaling to 100k+ Users

```php
// Process in background job
Bus::dispatch(new CalculateTrustScoresJob());

// Or use scheduler for daily runs
$schedule->command('fraud:calculate-trust-scores --stale')
    ->daily()
    ->at('02:00');
```

## Configuration

Add to `.env`:

```env
FRAUD_DETECTION_ENABLED=true
FRAUD_VELOCITY_THRESHOLD=10          # Invites in 5 minutes
FRAUD_VELOCITY_WINDOW=5              # Minutes
FRAUD_CLUSTER_THRESHOLD=5            # Accounts from same IP/device
FRAUD_ACCOUNT_AGE_DAYS=7             # Days to consider "new"
FRAUD_AUTO_BLOCK_SCORE=25            # Auto-block threshold
```

## Monitoring & Alerts

### Key Metrics to Monitor

```php
// Get high-risk users
$highRisk = $calculator->getHighRiskUsers();

// Get suspicious users
$suspicious = $calculator->getSuspiciousUsers();

// Get stale scores
$stale = $calculator->getUsersNeedingRecalculation();

// Get active fraud flags
$flags = FraudFlag::where('status', 'active')->count();
```

### Alert Scenarios

1. **User score drops below 30**: High risk, needs review
2. **New critical flag created**: Requires immediate investigation
3. **Device/IP clustering spike**: Possible bot network
4. **Circular referral chain**: Reward farming detected

## Security & Privacy

### Data Protection

- IP addresses and device fingerprints hashed when possible
- Device fingerprints use SHA256 hashing
- No PII stored in fraud flags
- Access controlled via admin middleware

### False Positive Management

- Every flag can be marked as "false_positive"
- Admins can whitelist legitimate users
- Resolved flags kept for audit trail
- Historical tracking of all flags

## Testing

### Manual Testing

```bash
# Create test users from same IP
DB::statement("UPDATE users SET ip_address='192.168.1.1' LIMIT 10");

# Run detection
php artisan fraud:detect-patterns --detection=ip

# Verify flags created
php artisan tinker
>>> FraudFlag::where('flag_type', 'SAME_IP_CLUSTER')->count()
```

### Unit Tests

```php
public function test_invite_velocity_detection()
{
    $user = User::factory()->create();
    
    // Create 15 invites in 5 minutes
    InviteLog::factory(15)->create([
        'referrer_id' => $user->id,
        'created_at' => now(),
    ]);
    
    $detector = app(InviteVelocityDetector::class);
    $result = $detector->detect($user);
    
    $this->assertTrue($result['is_suspicious']);
    $this->assertEquals(15, $result['recent_invite_count']);
}
```

## Troubleshooting

### High False Positive Rate

**Solution**: Adjust thresholds in service classes
- Velocity threshold: Currently >10 in 5 min
- Cluster threshold: Currently >=5 accounts
- Account age threshold: Currently <7 days

### Slow Bulk Calculation

**Solution**: 
- Increase chunk size: `--chunk=500`
- Run during off-peak hours
- Use background jobs instead of CLI

### Missing Device Fingerprints

**Solution**:
- Ensure `device_fingerprint` column populated in users table
- Run: `php artisan migration` for missing columns
- Check `InviteLog` records have fingerprint data

## Future Enhancements

1. **Machine Learning**: Use historical data to train anomaly detection
2. **Behavioral Analysis**: Track user behavior patterns over time
3. **Geographic Verification**: Detect impossible travel patterns
4. **Email Verification**: Flag accounts with disposable emails
5. **Phone Verification**: Cross-reference phone numbers
6. **Network Analysis**: Graph database for advanced circular pattern detection
7. **Rate Limiting**: Automatic temporary suspensions
8. **Custom Rules Engine**: Admin-configurable detection rules

## Support & Maintenance

### Regular Maintenance

```bash
# Daily
php artisan fraud:calculate-trust-scores --stale

# Weekly
php artisan fraud:detect-patterns --detection=all

# Monthly
php artisan fraud:calculate-trust-scores --all
```

### Database Cleanup

```sql
-- Archive old resolved flags (30+ days old)
DELETE FROM fraud_flags 
WHERE status = 'resolved' 
AND resolved_at < DATE_SUB(NOW(), INTERVAL 30 DAY);

-- Archive old completed invites (90+ days old)
DELETE FROM invite_logs 
WHERE status = 'completed' 
AND completed_at < DATE_SUB(NOW(), INTERVAL 90 DAY);
```

## License & Attribution

Part of SENETEL Platform Anti-Fraud System
