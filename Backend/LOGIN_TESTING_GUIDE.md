# Quick Testing Guide - SENETEL Login & Dashboards

## 🚀 Getting Started

### Prerequisites
- PHP 8.4+
- Laravel 12.x
- Database configured and running
- All migrations executed

### Start the Application
```bash
cd /home/alameen/SENETEL
php artisan serve
```

Then visit: `http://localhost:8000`

---

## 📋 Test Cases

### Test 1: Admin Login ✅
**Objective**: Verify admin login works and redirects to admin dashboard

**Steps**:
1. Go to `http://localhost:8000/login`
2. Look for **"👨‍💼 Admin"** button in navbar (red colored)
3. Click the admin button
4. Modal should appear with email and password fields
5. Enter credentials:
   - **Email**: `kingalameen@admin.local`
   - **Password**: `king`
6. Click **"Admin Sign In →"**
7. Should redirect to `http://localhost:8000/admin/`

**Expected Results**:
- ✅ No 419 error
- ✅ Modal opens smoothly
- ✅ Login processes without errors
- ✅ Redirects to admin dashboard
- ✅ Admin panel displays with all features (submissions, payouts, users, analytics)

---

### Test 2: Regular Login (Earner) ✅
**Objective**: Verify earner login works

**Steps**:
1. Go to `http://localhost:8000/login`
2. Use the main login form (not admin modal)
3. Enter earner credentials (or create a test account first)
4. Click **"Sign in"**
5. Should redirect to earner dashboard

**Expected Results**:
- ✅ No 419 error
- ✅ Login processes successfully
- ✅ Redirects to `/earner/dashboard`
- ✅ Shows available tasks and wallet

---

### Test 3: Business Login ✅
**Objective**: Verify business login works

**Steps**:
1. Go to `http://localhost:8000/login`
2. Use the main login form
3. Enter business credentials (or create a test account first)
4. Click **"Sign in"**
5. Should redirect to business dashboard

**Expected Results**:
- ✅ No 419 error
- ✅ Login processes successfully
- ✅ Redirects to `/business/dashboard`
- ✅ Shows business wallet and task management

---

### Test 4: Session Persistence ✅
**Objective**: Verify session remains after login

**Steps**:
1. Login as admin
2. Refresh page with F5
3. Navigate to different admin pages (submissions, payouts, users, analytics)
4. All pages should load without redirecting to login

**Expected Results**:
- ✅ Session persists across page refreshes
- ✅ User remains logged in
- ✅ All admin pages accessible

---

### Test 5: CSRF Protection ✅
**Objective**: Verify 419 error is fixed

**Steps**:
1. Login form should have `@csrf` token
2. Submit login form
3. Should NOT see "419 Page Expired" error
4. Should process login normally

**Expected Results**:
- ✅ No 419 errors
- ✅ Forms submit successfully
- ✅ CSRF tokens working properly

---

### Test 6: Logout ✅
**Objective**: Verify logout works

**Steps**:
1. Login as any user
2. Find logout button/link (usually in navbar)
3. Click logout
4. Should redirect to login page
5. Try accessing a protected route
6. Should redirect to login

**Expected Results**:
- ✅ Logout button works
- ✅ Redirects to login page
- ✅ Session cleared
- ✅ Protected routes require login again

---

### Test 7: Route Protection ✅
**Objective**: Verify unauthorized access is blocked

**Steps**:
1. Logout (or use incognito window)
2. Try to visit `/admin/` directly
3. Should redirect to login page
4. Try to visit `/earner/dashboard` directly
5. Should redirect to login page

**Expected Results**:
- ✅ All protected routes require authentication
- ✅ Redirects to login when not authenticated
- ✅ Maintains original intended URL for after-login redirect

---

### Test 8: Dashboard Routes ✅
**Objective**: Verify all 3 dashboards work

**Steps - Admin**:
1. Login as admin
2. Visit these routes:
   - `http://localhost:8000/admin/`
   - `http://localhost:8000/admin/submissions`
   - `http://localhost:8000/admin/payouts`
   - `http://localhost:8000/admin/users`
   - `http://localhost:8000/admin/analytics`
3. All should load without errors

**Steps - Earner**:
1. Login as earner
2. Visit these routes:
   - `http://localhost:8000/earner/dashboard`
   - `http://localhost:8000/earner/tasks`
   - `http://localhost:8000/earner/balance`
3. All should load without errors

**Steps - Business**:
1. Login as business
2. Visit these routes:
   - `http://localhost:8000/business/dashboard`
   - `http://localhost:8000/business/tasks`
   - `http://localhost:8000/business/wallet`
3. All should load without errors

**Expected Results**:
- ✅ All routes load correctly
- ✅ No 404 errors
- ✅ Correct content displays
- ✅ Styling looks good

---

### Test 9: Cross-Role Access Prevention ✅
**Objective**: Verify users can't access other role dashboards

**Steps**:
1. Login as earner
2. Try to visit `/business/dashboard`
3. Try to visit `/admin/`
4. Logout and login as business
5. Try to visit `/earner/dashboard`
6. Try to visit `/admin/`

**Expected Results**:
- ✅ Access is denied (redirect or error)
- ✅ Users can only access their own dashboard
- ✅ Non-admin users cannot access `/admin/*`

---

### Test 10: Mobile Responsiveness ✅
**Objective**: Verify dashboards work on mobile

**Steps**:
1. Open DevTools (F12)
2. Enable mobile view (Ctrl+Shift+M)
3. Test different screen sizes:
   - iPhone 12 (390×844)
   - iPad (768×1024)
   - Desktop (1920×1080)
4. Login and navigate dashboard
5. All elements should be visible and functional

**Expected Results**:
- ✅ Responsive layout works
- ✅ Sidebar collapses on mobile
- ✅ Content is readable
- ✅ Buttons are touchable
- ✅ No horizontal scrolling (except where needed)

---

## 🔍 Browser Developer Tools Checks

### Check Network Tab
1. Open DevTools → Network tab
2. Login and submit form
3. Look for network requests:
   - ✅ Form POST to `/login`
   - ✅ Response should be 302 redirect
   - ✅ Redirect to correct dashboard
   - ❌ NO 419 errors

### Check Console Tab
1. Open DevTools → Console tab
2. Navigate between pages
3. Look for:
   - ✅ No JavaScript errors (red messages)
   - ✅ No console warnings (yellow messages)
   - ❌ No "CSRF token" errors

### Check Storage Tab
1. Open DevTools → Storage/Application tab
2. Click on Cookies
3. Should see:
   - ✅ `XSRF-TOKEN` cookie
   - ✅ `LARAVEL_SESSION` cookie
   - ✅ Other tracking cookies (Google Analytics, etc.)

### Check Performance
1. DevTools → Performance tab
2. Refresh page
3. Check load time:
   - ✅ Page loads in under 2 seconds
   - ✅ CSS, JavaScript loaded quickly
   - ✅ No blocked resources

---

## 🐛 Common Issues & Quick Fixes

### Issue: 419 Page Expired
**Solution**: ✅ Already fixed!
- Verify `config/session.php` has: `'driver' => env('SESSION_DRIVER', 'file')`
- Run: `php artisan config:clear && php artisan cache:clear`
- Restart Laravel server: Stop with Ctrl+C, then `php artisan serve`

### Issue: Cannot see admin button
**Solution**:
- Clear browser cache (Ctrl+Shift+Delete)
- Run: `php artisan view:clear`
- Hard refresh page (Ctrl+Shift+R)
- Check if button code exists in `resources/views/auth/login.blade.php` line 395+

### Issue: Login redirects to login again
**Solution**:
- Check user `account_type` and `is_admin` fields in database
- Run: `php artisan tinker`
- Check: `User::where('email', 'kingalameen@admin.local')->first();`
- Should show: `is_admin = true`, `account_type = 'admin'`

### Issue: Dashboard shows blank page
**Solution**:
- Check browser console (F12 → Console)
- Look for JavaScript errors
- Check server logs: `storage/logs/laravel.log`
- Ensure database connection works

### Issue: Session expires too quickly
**Solution**:
- Check `config/session.php` - `'lifetime' => 120` (minutes)
- Increase lifetime if needed
- Ensure `storage/framework/sessions/` is writable

---

## 📞 Debugging Commands

Run these if tests fail:

```bash
# Check database connection
php artisan tinker
> DB::connection()->getPdo()

# Check admin user exists
php artisan tinker
> User::where('email', 'kingalameen@admin.local')->first();

# Check session driver
php artisan tinker
> config('session.driver')

# Check routes
php artisan route:list | grep -E "admin|earner|business"

# Check migrations
php artisan migrate:status

# Restart everything
php artisan migrate:refresh --seed
php artisan serve
```

---

## ✅ Sign-Off Checklist

Before considering testing complete, verify:

- [ ] All 3 login flows work (admin, earner, business)
- [ ] No 419 errors
- [ ] Sessions persist
- [ ] Logout works
- [ ] Protected routes require auth
- [ ] Responsive design works
- [ ] Admin dashboard displays all features
- [ ] Earner dashboard shows tasks
- [ ] Business dashboard shows wallet
- [ ] No console errors
- [ ] No server errors in logs

---

**Last Updated**: March 12, 2026
**Status**: ✅ READY FOR TESTING
