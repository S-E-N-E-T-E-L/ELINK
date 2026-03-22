# SENETEL Phase 1 - Developer Quick Reference

## 🎯 What is SENETEL?

A Laravel-based social growth platform that uses referral links to track user acquisition and network relationships.

---

## 📌 Phase 1 Features (MVP)

| Feature | Status | Example |
|---------|--------|---------|
| User Registration | ✅ Working | `/register` |
| User Login | ✅ Working | `/login` |
| User Logout | ✅ Working | `POST /logout` |
| Referral Code Generation | ✅ Working | `a1b2c3d4` (auto-generated) |
| Referral Links | ✅ Working | `/ref/a1b2c3d4` |
| Referral Tracking | ✅ Working | Stores referrer-referred relationship |
| Dashboard | ✅ Working | Shows personal referral link |

---

## 🏗️ Database Schema

### Users Table
```
id (PRIMARY KEY)
name
email (UNIQUE)
password
referral_code (UNIQUE)
email_verified_at
remember_token
timestamps
```

### Referrals Table
```
id (PRIMARY KEY)
referrer_id (FOREIGN KEY → users.id CASCADE)
referred_id (FOREIGN KEY → users.id CASCADE)
timestamps
```

---

## 🔄 How Referral Works

### Step 1: User Creates Account
```
User A registers
↓
referral_code auto-generated (e.g., "a1b2c3d4")
↓
User A can share: http://localhost:8000/ref/a1b2c3d4
```

### Step 2: Another User Clicks Referral Link
```
User B clicks: http://localhost:8000/ref/a1b2c3d4
↓
ReferralController validates code
↓
session(['referrer_id' => 1]) stored (User A's ID)
↓
Redirects to /register
```

### Step 3: New User Registers
```
User B fills registration form
↓
User B account created
↓
storeReferral() checks session
↓
Referral record created: referrer_id=1, referred_id=2
↓
Session cleared: session()->forget('referrer_id')
↓
User B logged in & redirected to dashboard
```

---

## 💻 Code Examples

### Get a User's Referrals
```php
// How many people User A referred
$user = User::find(1);
$user->referrals()->count(); // Returns: 5

// Get details of all referred users
$referred = $user->referrals()
    ->with('referred')
    ->get()
    ->pluck('referred');

foreach ($referred as $user) {
    echo $user->name . " (" . $user->email . ")";
}
```

### Get Who Referred a User
```php
$user = User::find(5);
$referrer = $user->referrer;

echo "Referred by: " . $referrer->name;
echo "Email: " . $referrer->email;
echo "Referral Code: " . $referrer->referral_code;
```

### Get Detailed Referral Info
```php
$referral = Referral::find(1);

// Who referred
$referral->referrer->name;     // "John Doe"
$referral->referrer->email;    // "john@example.com"

// Who was referred
$referral->referred->name;     // "Jane Smith"
$referral->referred->email;    // "jane@example.com"

// When
$referral->created_at;         // "2026-03-11 12:00:00"
```

### Create Custom Query
```php
// Find all users referred by "john@example.com"
$john = User::where('email', 'john@example.com')->first();
$johns_referrals = $john->referrals()
    ->with('referred')
    ->where('created_at', '>=', now()->subDays(7))
    ->get();

echo "Last week referrals: " . $johns_referrals->count();
```

---

## 🛣️ Routes

| Method | Path | Controller | Purpose |
|--------|------|-----------|---------|
| GET | `/` | - | Welcome page |
| GET | `/register` | RegisteredUserController | Show registration form |
| POST | `/register` | RegisteredUserController | Process registration |
| GET | `/login` | AuthenticatedSessionController | Show login form |
| POST | `/login` | AuthenticatedSessionController | Process login |
| POST | `/logout` | AuthenticatedSessionController | Logout user |
| GET | `/ref/{code}` | ReferralController | Handle referral link |
| GET | `/dashboard` | - | Show dashboard (protected) |

---

## 🔐 Security Features

| Feature | Implementation | Benefit |
|---------|---|---|
| Session Clearing | `session()->forget('referrer_id')` | Prevents fraud |
| Rate Limiting | 10 clicks/minute per IP | Prevents spam |
| Validation | Referral code checked before use | Bad UX protection |
| CSRF Protection | Built into forms | XSS prevention |
| Foreign Keys | CASCADE deletion | Data integrity |
| Unique Codes | Database constraint | No duplicate codes |

---

## 🧪 Testing

### Quick Test: Register via Referral
```bash
# 1. Start Laravel
php artisan serve

# 2. In another terminal, access tinker
php artisan tinker

# 3. Get a user's referral code
$user = User::first();
echo $user->referral_code;  // e.g., "a1b2c3d4"

# 4. Visit in browser
http://127.0.0.1:8000/ref/a1b2c3d4

# 5. Register new user

# 6. Check database
$referrals = Referral::where('referrer_id', 1)->get();
echo $referrals->count();  // Should be > 0
```

---

## 📂 Key Files

| File | Purpose |
|------|---------|
| `app/Models/User.php` | User model + relationships |
| `app/Models/Referral.php` | Referral model + relationships |
| `app/Http/Controllers/ReferralController.php` | Referral logic |
| `app/Http/Controllers/Auth/RegisteredUserController.php` | Registration |
| `routes/web.php` | All routes |
| `database/migrations/` | Database schema |
| `resources/views/dashboard.blade.php` | Dashboard with referral link |

---

## ⚙️ Configuration

### Rate Limiting (bootstrap/app.php)
```php
$middleware->throttle('referral', '10,1');  // 10 clicks per 1 minute
```

Change `'10,1'` to:
- `'5,1'` → 5 clicks per minute
- `'20,2'` → 20 clicks per 2 minutes
- `'60,5'` → 60 clicks per 5 minutes

---

## 🚀 Deployment

```bash
# Prepare environment
cp .env.example .env

# Generate app key
php artisan key:generate

# Run migrations
php artisan migrate

# Clear cache
php artisan config:clear
php artisan cache:clear

# Set to production
# In .env: APP_ENV=production, APP_DEBUG=false

# Start server
php artisan serve
```

---

## 📊 Phase 1 Statistics

- **Lines of Code:** ~500
- **Database Tables:** 5 (users, referrals, cache, sessions, jobs)
- **Models:** 2 (User, Referral)
- **Controllers:** 1 custom (ReferralController) + 8 Breeze
- **Migrations:** 6
- **Routes:** 10

---

## 🎓 Learning Path

### Beginner
1. Understand user registration flow
2. Check how referral codes are generated
3. Test referral link manually

### Intermediate
1. Study ReferralController code
2. Explore database relationships
3. Write custom referral queries

### Advanced
1. Add new features (Phase 2)
2. Optimize database queries
3. Add analytics/reporting

---

## 🐛 Troubleshooting

### Issue: Referral code not generating
```php
// Check User model boot() method is correct
// Regenerate codes (careful in production!)
User::whereNull('referral_code')->each(function($user) {
    $user->referral_code = substr(md5(time()), 0, 8);
    $user->save();
});
```

### Issue: Rate limiting not working
```bash
# Make sure cache is configured
php artisan config:clear

# Test rate limiter
php artisan tinker
> RateLimiter::attempt('test', 5, fn() => 'ok');
```

### Issue: Session not clearing
```php
// Check RegisteredUserController calls storeReferral()
// Check ReferralController clears session
dd(session()->all());  // Debug session contents
```

---

## 📞 Support

- **Documentation:** See `PHASE1_PRODUCTION_REVIEW.md`
- **Code Questions:** Check inline comments
- **Database Questions:** Review migrations
- **API Questions:** Check routes/web.php

---

## 🎯 Next Phase (Phase 2)

Ready to build:
- ✨ Invite statistics
- 📊 Referral graphs
- 🏆 Trust scores
- 🛡️ Fake account detection

---

**Last Updated:** March 11, 2026  
**Version:** 1.0
