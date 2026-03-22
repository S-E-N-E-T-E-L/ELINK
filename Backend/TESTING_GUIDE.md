# 🧪 Quick Start Testing Guide

---

## Before You Start

**Prerequisites:**
- ✅ Application running on `php artisan serve`
- ✅ Database migrations applied: `php artisan migrate`
- ✅ Browser: Chrome, Firefox, Safari, or Edge

---

## 🎯 Step-by-Step Testing

### STEP 1: Register as Business User (5 minutes)

1. Go to `http://localhost:8000/register`
2. Fill in registration form:
   - **Name**: Test Business Co.
   - **Email**: business@test.com
   - **Password**: password123
   - **Confirm Password**: password123
   - **User Type**: Select "Business Owner"
3. Click "Register"

**Expected Result**: 
- ✅ User created
- ✅ Redirected to business dashboard
- ✅ Welcome message shown
- ✅ BusinessWallet auto-created with $0 balance

---

### STEP 2: Add Funds to Wallet (3 minutes)

1. Click "Wallet" in navigation
2. You should see:
   - **Current Balance**: $0.00
   - **Total Funded**: $0.00
   - **Total Spent**: $0.00

3. Fill in "Add Funds" form:
   - **Amount**: $500
   - **Payment Method**: Stripe Card
   - **Payment Account**: business@test.com

4. Click "Add Funds"

**Expected Result**:
- ✅ Success message: "Funds added successfully!"
- ✅ Balance updates to: $500.00
- ✅ Total Funded shows: $500.00
- ✅ Last Funded Date updates

---

### STEP 3: Create First Task (5 minutes)

1. Click "Post New Task" button
2. Fill in task details:

**Task Details Section:**
- **Title**: Download MyApp
- **Description**: Download and install MyApp from your device's app store
- **Task Type**: App Download
- **Category**: Mobile Apps

**App/Website Section:**
- **App Download URL**: https://play.google.com/store/apps/details?id=com.example.myapp
- **Requirements**: Must be Android device, app must be fully installed

**Budget Section:**
- **Amount Per User**: $0.50
- **Number of Users**: 20

3. Watch the calculator:
   - Expected total: $0.50 × 20 = $10.00
   - Available balance: $500.00
   - ✅ Button should be enabled (green)

4. Click "Create & Post Task"

**Expected Result**:
- ✅ Success message: "Task posted successfully!"
- ✅ Wallet balance reduces: $500.00 → $490.00
- ✅ Redirected to tasks list
- ✅ New task appears in "Recent Tasks"

---

### STEP 4: Create Multiple Tasks (5 minutes)

1. Click "Post New Task" again
2. Create 2 more tasks with different types:

**Task 2: Website Visit**
- Title: Visit Our Website
- Type: Website Visit
- Website URL: https://example.com
- Amount: $0.25 × 10 users = $2.50
- Click "Create & Post Task"

**Task 3: User Registration**
- Title: Register for Beta App
- Type: User Registration
- Amount: $1.00 × 5 users = $5.00
- Click "Create & Post Task"

**Expected Result**:
- ✅ All 3 tasks visible in tasks list
- ✅ Balance reduced: $490.00 → $482.50 → $477.50
- ✅ Recent tasks section on dashboard shows all 3

---

### STEP 5: Test Dashboard Overview (2 minutes)

1. Click "Dashboard" in navigation
2. Verify statistics show:
   - **Available Balance**: $477.50 ✅
   - **Active Tasks**: 3 ✅
   - **Total Users**: 35 (20 + 10 + 5) ✅
   - **Total Budget**: $17.50 ✅

3. Verify recent tasks display:
   - All 3 tasks visible ✅
   - Progress bars show 0% ✅
   - Amount and user counts visible ✅

---

### STEP 6: Test Task Pause/Resume (3 minutes)

1. Go to "Tasks" tab
2. Click "View" on first task
3. You should see task details with:
   - Title, description, type
   - Amount per user
   - Target users / completed users
   - Budget information

4. Go back to tasks list
5. Click "Pause" button on first task

**Expected Result**:
- ✅ Task status changes to "Paused"
- ✅ Button changes to "Resume"
- ✅ Success message shown

6. Click "Resume" button

**Expected Result**:
- ✅ Task status changes to "Active"
- ✅ Button changes to "Pause"
- ✅ Success message shown

---

### STEP 7: Test Form Validation (3 minutes)

**Test 1: Insufficient Balance**
1. Try to create task with:
   - Amount: $100 per user
   - Users: 10
   - Total needed: $1,000
   - Current balance: $477.50

**Expected Result**:
- ✅ Error message: "Insufficient wallet balance"
- ✅ Task NOT created
- ✅ Balance unchanged

**Test 2: Invalid Amount**
1. Try to add funds with:
   - Amount: $5 (too low, minimum is $10)

**Expected Result**:
- ✅ Validation error shown
- ✅ Error message displays

**Test 3: Missing Required Field**
1. Try to create task without title

**Expected Result**:
- ✅ Error message: "Title is required"
- ✅ Form data preserved

---

### STEP 8: Test Budget Calculator (2 minutes)

1. Go to "Post New Task"
2. Enter:
   - Amount per user: $0.75
   - Number of users: 50

**Expected Result**:
- ✅ Budget calculator shows: $37.50
- ✅ Available balance shows: $477.50
- ✅ Button enabled (green)

3. Change amount to $0.10

**Expected Result**:
- ✅ Budget updates instantly to: $5.00
- ✅ Changes are real-time (no page reload)

---

### STEP 9: Test Navigation (2 minutes)

1. Click each navigation link:
   - Dashboard → ✅ Shows overview & stats
   - Wallet → ✅ Shows balance & add funds form
   - My Tasks → ✅ Shows task list
   - Post New Task → ✅ Shows form
   - Logo → ✅ Returns to dashboard

**Expected Result**:
- ✅ All links work
- ✅ No 404 errors
- ✅ No console errors

---

### STEP 10: Test Mobile Responsiveness (3 minutes)

1. Open browser DevTools (F12)
2. Click responsive design mode (Ctrl+Shift+M)
3. Test on different screen sizes:

**Mobile (375px)**:
- ✅ Layout stacks vertically
- ✅ Text readable
- ✅ Buttons clickable
- ✅ Forms usable

**Tablet (768px)**:
- ✅ 2-column layout
- ✅ Cards properly sized
- ✅ Navigation works

**Desktop (1024px+)**:
- ✅ 3-column grid
- ✅ Full-width display
- ✅ Optimal spacing

---

## 🧮 Test Data Verification

### Check Database (Optional)

```bash
# Connect to Laravel Tinker
php artisan tinker

# Check wallet balance
User::where('email', 'business@test.com')->first()->businessWallet->balance
# Should return: 477.5

# Check tasks
User::where('email', 'business@test.com')->first()->businessTasks->count()
# Should return: 3

# Check total spent
User::where('email', 'business@test.com')->first()->businessTasks->sum('total_spent')
# Should return: 17.50 (or similar based on your test)
```

---

## 🐛 Troubleshooting

### Issue: Page shows blank or error

**Solution:**
1. Check browser console (F12) for JavaScript errors
2. Check Laravel logs: `tail -f storage/logs/laravel.log`
3. Clear cache: `php artisan cache:clear`
4. Clear views: `php artisan view:clear`

### Issue: Wallet balance not updating

**Solution:**
1. Refresh page (Ctrl+F5 hard refresh)
2. Check database: `php artisan tinker` → Check balance
3. Verify migration ran: `php artisan migrate:status`

### Issue: Task creation fails

**Solution:**
1. Check validation errors on page
2. Ensure you have sufficient balance
3. Verify all required fields filled
4. Check app/website URLs are valid format

### Issue: Buttons not working

**Solution:**
1. Check browser console for JavaScript errors
2. Ensure JavaScript enabled
3. Try different browser
4. Clear browser cache

### Issue: Forms don't submit

**Solution:**
1. Check for red error messages
2. Verify @csrf token in form
3. Check form method (POST)
4. Verify all required fields filled

---

## ✅ Test Completion Checklist

Print this and check off as you test:

- [ ] Register as business user
- [ ] View wallet with $0 balance
- [ ] Add $500 to wallet
- [ ] Verify balance updates
- [ ] Create first task
- [ ] Verify balance deducted
- [ ] Create 2nd task
- [ ] Create 3rd task
- [ ] Dashboard shows correct stats
- [ ] Dashboard shows recent tasks
- [ ] View task details
- [ ] Pause a task
- [ ] Resume a task
- [ ] Test budget calculator
- [ ] Test form validation (insufficient balance)
- [ ] Test form validation (invalid amount)
- [ ] Test mobile layout
- [ ] Test tablet layout
- [ ] Test desktop layout
- [ ] Click all navigation links
- [ ] All pages load without errors
- [ ] No console errors in browser
- [ ] No PHP errors in logs

**Total Tests**: 22  
**Time Estimate**: 45-60 minutes  
**Status**: [ ] COMPLETE

---

## 📊 Expected Results Summary

| Test | Expected | Result |
|------|----------|--------|
| Registration | Account created | ✅ |
| Wallet creation | Auto-created | ✅ |
| Add funds | Balance increases | ✅ |
| Create task | Budget deducted | ✅ |
| Task listing | All visible | ✅ |
| Dashboard stats | Correct totals | ✅ |
| Pause task | Status changes | ✅ |
| Form validation | Error shown | ✅ |
| Mobile layout | Responsive | ✅ |
| Navigation | All working | ✅ |

---

## 🎉 Success Criteria

You'll know everything is working when:

✅ You can register as a business user  
✅ Wallet auto-creates with $0 balance  
✅ You can add funds and see balance increase  
✅ You can create tasks and see budget deducted  
✅ Dashboard shows correct statistics  
✅ All tasks visible in listing  
✅ Can pause/resume tasks  
✅ Form validation prevents errors  
✅ UI responsive on all devices  
✅ No errors in logs or console  

---

## 🚀 Next Steps After Testing

1. ✅ **Document Results**: Note any issues found
2. ✅ **Report Bugs**: If found, note details for fixes
3. ✅ **Test Edge Cases**: Try extreme values
4. ✅ **Performance Test**: Create many tasks
5. ✅ **Security Test**: Try to hack/bypass validation
6. ✅ **Ready for Phase 4**: Once all tests pass

---

## 📝 Test Report Template

```
Date: _______________
Tester: _______________
Browser: _______________
OS: _______________

TESTS PASSED: ___ / 22

Issues Found:
1. _______________
2. _______________
3. _______________

Notes:
_______________
_______________

Recommendation:
[ ] Ready for Phase 4
[ ] Needs bug fixes
[ ] Needs improvements
```

---

**Happy Testing! 🎉**

If you encounter issues, check the `DEVELOPER_REFERENCE.md` or review the code comments in the model/controller files.

Remember: This is production-ready code, but always test thoroughly before deploying to live servers!
