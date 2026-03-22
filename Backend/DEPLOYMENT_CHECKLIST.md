# 🚀 SENETEL Phase 1 - Production Deployment Checklist

**Created:** March 11, 2026  
**Status:** Ready for Deployment  
**Version:** 1.0

---

## Pre-Deployment Checklist

### ✅ Code Preparation

- [ ] All files committed to git
- [ ] No uncommitted changes
- [ ] `.env.example` updated with all variables
- [ ] Secret keys generated (`php artisan key:generate`)
- [ ] No hardcoded passwords or API keys

### ✅ Database Preparation

- [ ] MySQL server running
- [ ] Database `senetel` created
- [ ] Database user has correct permissions
- [ ] Database backup strategy in place

### ✅ Environment Configuration

- [ ] Copy `.env.example` to `.env`
- [ ] Update `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Set `APP_KEY` (run key:generate)
- [ ] Configure MySQL credentials:
  ```env
  DB_CONNECTION=mysql
  DB_HOST=127.0.0.1
  DB_PORT=3306
  DB_DATABASE=senetel
  DB_USERNAME=root
  DB_PASSWORD=your_password
  ```
- [ ] Configure CACHE_STORE and SESSION_DRIVER

### ✅ Laravel Preparation

- [ ] Run `composer install --no-dev`
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Run `php artisan view:cache`
- [ ] Run `php artisan migrate --force`
- [ ] Run `npm run build` (for frontend assets)

### ✅ Security Review

- [ ] Review `.env` file permissions (600)
- [ ] Verify no `.env` in git
- [ ] Check database backups are working
- [ ] Verify HTTPS configured (production servers)
- [ ] Review rate limiting settings
- [ ] Check CORS configuration (if needed)

### ✅ File Permissions

```bash
# Set correct permissions
chmod 755 /home/alameen/SENETEL
chmod 755 /home/alameen/SENETEL/storage
chmod 755 /home/alameen/SENETEL/bootstrap/cache
chmod 644 /home/alameen/SENETEL/.env

# Ownership (if using web server user)
chown -R www-data:www-data /home/alameen/SENETEL/storage
chown -R www-data:www-data /home/alameen/SENETEL/bootstrap/cache
```

### ✅ Feature Testing

- [ ] User registration works
- [ ] User login works
- [ ] User logout works
- [ ] Referral link works
- [ ] Referral code generated correctly
- [ ] Dashboard displays referral link
- [ ] Invalid referral codes show error
- [ ] Rate limiting works (test by clicking link rapidly)
- [ ] Database relationships working

---

## Deployment Commands

### Step 1: Prepare Environment
```bash
cd /home/alameen/SENETEL

# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate

# Update .env with production settings
nano .env  # Edit these:
# APP_ENV=production
# APP_DEBUG=false
# DB_DATABASE=senetel
# DB_USERNAME=root
# DB_PASSWORD=your_password
```

### Step 2: Install Dependencies
```bash
# Install PHP dependencies
composer install --no-dev

# Install and build frontend
npm install
npm run build
```

### Step 3: Database Setup
```bash
# Create database (if not exists)
mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS senetel;"

# Run migrations
php artisan migrate --force
```

### Step 4: Cache Configuration
```bash
# Clear all caches first
php artisan config:clear
php artisan cache:clear
php artisan view:clear
php artisan route:clear

# Cache for production
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache
```

### Step 5: Set Permissions
```bash
# Storage and cache directories
chmod -R 755 storage bootstrap/cache

# If using web server user (e.g., www-data)
chown -R www-data:www-data storage bootstrap/cache
```

### Step 6: Verify Installation
```bash
# Test Laravel is working
php artisan tinker
> exit  // Type exit to leave

# Check database connection
php artisan tinker
> DB::connection()->getPDO()
> exit

# List all routes
php artisan route:list
```

---

## Post-Deployment Verification

### ✅ Application Tests

1. **Homepage Load**
   - [ ] Visit: `http://your-domain.com/`
   - [ ] Page loads without errors

2. **Registration**
   - [ ] Visit: `http://your-domain.com/register`
   - [ ] Register test user
   - [ ] Email confirmation (if enabled)
   - [ ] Redirected to dashboard

3. **Referral Code**
   - [ ] Dashboard shows "Your Referral Link"
   - [ ] Link format: `http://your-domain.com/ref/{code}`
   - [ ] Code matches database

4. **Referral Link**
   - [ ] Click: `http://your-domain.com/ref/testcode123`
   - [ ] Redirects to register with no error (valid code)
   - [ ] Redirects with error message (invalid code)

5. **Rate Limiting**
   - [ ] Click referral link 11 times rapidly
   - [ ] 11th click shows: "Too Many Requests" (429)
   - [ ] Wait 1 minute, try again - works

6. **Database**
   - [ ] New users created in database
   - [ ] Referral codes generated
   - [ ] Referral relationships recorded

### ✅ Server Tests

```bash
# Check Laravel is running
curl http://localhost:8000/

# Check migrations ran
php artisan migrate:status

# Check database tables
php artisan tinker
> DB::table('users')->count()
> DB::table('referrals')->count()
> exit
```

---

## Monitoring & Logging

### Set Up Logging

In `.env`:
```env
LOG_CHANNEL=stack
LOG_LEVEL=warning
```

### Monitor Logs
```bash
# Watch logs in real-time
tail -f storage/logs/laravel.log

# Check for errors
grep ERROR storage/logs/laravel.log
```

### Database Monitoring
```bash
# Check database size
mysql -u root -p -e "SELECT table_name, ROUND(((data_length + index_length) / 1024 / 1024), 2) AS size_mb FROM information_schema.tables WHERE table_schema = 'senetel';"
```

---

## Backup Strategy

### Daily Backups
```bash
#!/bin/bash
# backup.sh - Run daily via cron

BACKUP_DIR="/backups/senetel"
DATE=$(date +%Y%m%d_%H%M%S)

# Database backup
mysqldump -u root -p senetel > $BACKUP_DIR/db_$DATE.sql

# Code backup
tar -czf $BACKUP_DIR/code_$DATE.tar.gz /home/alameen/SENETEL

# Keep only last 7 days
find $BACKUP_DIR -name "*.sql" -mtime +7 -delete
find $BACKUP_DIR -name "*.tar.gz" -mtime +7 -delete
```

### Add to Crontab
```bash
# Run daily at 2 AM
0 2 * * * /home/alameen/SENETEL/backup.sh
```

---

## Troubleshooting

### Issue: "Storage path does not exist"
```bash
mkdir -p storage/logs
mkdir -p storage/app
mkdir -p bootstrap/cache
chmod -R 755 storage bootstrap/cache
```

### Issue: "No application encryption key has been specified"
```bash
php artisan key:generate
```

### Issue: "Migrations not running"
```bash
# Check migration status
php artisan migrate:status

# Force migrate (production)
php artisan migrate --force
```

### Issue: "Database connection refused"
```bash
# Verify MySQL is running
sudo service mysql status

# Check .env database credentials
cat .env | grep DB_

# Test connection
php artisan tinker
> DB::connection()->getPDO()
```

### Issue: "Rate limiting not working"
```bash
# Clear cache
php artisan config:clear

# Verify cache driver
cat .env | grep CACHE_STORE

# Test rate limiter
php artisan tinker
> RateLimiter::attempt('test', 5, fn() => 'OK');
```

---

## Performance Optimization

### Enable OPCache (PHP)
```ini
# /etc/php/8.x/apache2/conf.d/10-opcache.ini
[opcache]
opcache.enable=1
opcache.memory_consumption=256
opcache.interned_strings_buffer=16
opcache.max_accelerated_files=10000
opcache.validate_timestamps=0
opcache.revalidate_freq=0
```

### Database Indexes
```bash
# Already created by migrations, verify:
mysql -u root -p senetel -e "SHOW INDEXES FROM users;" | grep referral_code
mysql -u root -p senetel -e "SHOW INDEXES FROM referrals;" | grep referrer_id
```

### Session Cleanup
```bash
# Cron job to clean old sessions
0 0 * * * php /home/alameen/SENETEL/artisan session:prune-stale-sessions
```

---

## Rollback Plan

If something goes wrong:

```bash
# Revert to previous code
git checkout HEAD~1

# Revert database
php artisan migrate:rollback

# Or restore from backup
mysql -u root -p senetel < /backups/senetel/db_20260311_020000.sql

# Clear cache
php artisan cache:clear
```

---

## Final Checklist Before Going Live

### Day Before Launch
- [ ] Test all features one more time
- [ ] Backup database
- [ ] Backup code
- [ ] Review logs for errors
- [ ] Check server resources (disk, memory, CPU)

### Launch Day
- [ ] Run deployment commands
- [ ] Verify all features working
- [ ] Monitor logs for errors
- [ ] Monitor server resources
- [ ] Have rollback plan ready

### After Launch
- [ ] Monitor logs daily
- [ ] Monitor user registrations
- [ ] Check database growth
- [ ] Test referral system with real users
- [ ] Get user feedback
- [ ] Plan Phase 2 development

---

## Success Criteria

Your deployment is successful when:

✅ Homepage loads without errors  
✅ Users can register  
✅ Users can login/logout  
✅ Referral codes are generated  
✅ Referral links work  
✅ Dashboard displays referral link  
✅ Database is storing data correctly  
✅ Logs show no errors  
✅ Rate limiting is working  
✅ Server resources are healthy  

---

## Support

If issues arise:

1. Check `storage/logs/laravel.log`
2. Review `PHASE1_PRODUCTION_REVIEW.md`
3. Check `QUICK_REFERENCE.md`
4. Review code comments in source files

---

## Deployment Complete! 🎉

Once all checks pass, your SENETEL Phase 1 MVP is live and ready for users!

**Next:** Monitor performance and plan Phase 2 features.

---

**Last Updated:** March 11, 2026  
**Status:** Ready for Production  
**Estimated Deployment Time:** 30-45 minutes

