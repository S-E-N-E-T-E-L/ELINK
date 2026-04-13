# 🔧 Developer Quick Reference - SENETEL Business Dashboard

---

## 📍 File Locations

### Controllers
- **BusinessDashboardController**: `app/Http/Controllers/BusinessDashboardController.php`
- **EarnerDashboardController** (coming soon): `app/Http/Controllers/EarnerDashboardController.php`

### Models
- **User**: `app/Models/User.php` (updated)
- **BusinessWallet**: `app/Models/BusinessWallet.php` (NEW)
- **BusinessTask**: `app/Models/BusinessTask.php` (NEW)
- **TaskSubmission**: `app/Models/TaskSubmission.php` (NEW)

### Views
- **Business Dashboard**: `resources/views/dashboards/business/`
  - `index.blade.php` - Main dashboard
  - `wallet.blade.php` - Wallet management
  - `create-task.blade.php` - Task creation
  - `tasks.blade.php` - Task listing

### Routes
- **Web Routes**: `routes/web.php` (updated with 10 business routes)

### Migrations
- **Business Wallets**: `database/migrations/2026_03_12_000001_create_business_wallets_table.php`
- **Business Tasks**: `database/migrations/2026_03_12_000002_create_business_tasks_table.php`
- **Task Submissions**: `database/migrations/2026_03_12_000003_create_task_submissions_table.php`

---

## 🚀 Quick Commands

### Run Migrations
```bash
php artisan migrate
```

### Create a New Migration
```bash
php artisan make:migration migration_name --create=table_name
```

### Create a New Model
```bash
php artisan make:model ModelName
```

### Create a Controller
```bash
php artisan make:controller ControllerName
```

### Run Tests
```bash
php artisan test
```

### Clear Cache
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Serve Application
```bash
php artisan serve
```

---

## 📊 Database Schema Quick View

### business_wallets
```sql
id | user_id | balance | total_funded | total_spent | payment_method | payment_account | is_verified | last_funded_at
```

### business_tasks
```sql
id | user_id | title | description | type | app_url | website_url | amount_per_user | target_users | completed_users | total_budget | total_spent | category | requirements | status
```

### task_submissions
```sql
id | task_id | user_id | status | submission_data | amount_earned | submitted_at | verified_at | rejection_reason | paid_at
```

---

## 🔐 Authentication & Authorization

### Check if User is Business Owner
```php
if (auth()->user()->user_type === 'business') {
    // Show business dashboard
}
```

### Check if User Owns Task
```php
if ($task->user_id === auth()->id()) {
    // User can edit/delete task
}
```

### Middleware Protection
```php
Route::middleware(['auth', 'verified'])->group(function() {
    // Routes here require authentication
});
```

---

## 💻 Common Code Snippets

### Get User's Wallet
```php
$wallet = auth()->user()->businessWallet;
```

### Get User's Tasks
```php
$tasks = auth()->user()->businessTasks()->get();
$activeTasks = auth()->user()->businessTasks()->where('status', 'active')->get();
```

### Get Task's Submissions
```php
$submissions = $task->submissions()->get();
$verified = $task->submissions()->where('status', 'verified')->get();
```

### Check Wallet Balance
```php
if ($wallet->hasSufficientBalance($amount)) {
    $wallet->deductFunds($amount);
}
```

### Get Task Completion %
```php
$percentage = $task->getCompletionPercentage();
echo $percentage . "%"; // e.g., 45%
```

### Get Remaining Budget
```php
$remaining = $task->getRemainingBudget();
if ($remaining > 0) {
    echo "Remaining: $" . $remaining;
}
```

---

## 🎯 Form Validation

### Validate Add Funds Form
```php
$request->validate([
    'amount' => 'required|numeric|min:10|max:50000',
    'payment_method' => 'required|in:stripe,paypal,bank_transfer',
    'payment_account' => 'required|string|min:3|max:255',
]);
```

### Validate Create Task Form
```php
$request->validate([
    'title' => 'required|string|max:255',
    'description' => 'required|string',
    'type' => 'required|in:app_download,website_visit,survey,registration,custom',
    'app_url' => 'required_if:type,app_download|url',
    'website_url' => 'required_if:type,website_visit|url',
    'amount_per_user' => 'required|numeric|min:0.10|max:1000',
    'target_users' => 'required|integer|min:1|max:100000',
    'category' => 'required|string|max:100',
    'requirements' => 'required|string',
]);
```

---

## 🎨 UI Components Used

### Cards
```blade
<div class="card bg-dark border-0">
    <div class="card-body">
        <!-- Content -->
    </div>
</div>
```

### Badges
```blade
<span class="badge bg-success">Active</span>
<span class="badge bg-warning">Pending</span>
<span class="badge bg-danger">Rejected</span>
```

### Progress Bar
```blade
<div class="progress">
    <div class="progress-bar" style="width: {{ $percentage }}%">
        {{ $percentage }}%
    </div>
</div>
```

### Alert Messages
```blade
@if ($errors->any())
    <div class="alert alert-danger">
        @foreach ($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif

@if (session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif
```

---

## 📱 Responsive Breakpoints

- **Mobile**: < 768px
- **Tablet**: 768px - 1024px
- **Desktop**: > 1024px

All views use Bootstrap grid system:
```blade
<div class="container">
    <div class="row">
        <div class="col-md-6 col-lg-4">
            <!-- Content scales responsively -->
        </div>
    </div>
</div>
```

---

## 🔄 User Type Routing

### In Controller
```php
public function dashboard() {
    if (auth()->user()->user_type === 'business') {
        return view('dashboards.business.index');
    } else if (auth()->user()->user_type === 'earner') {
        return view('dashboards.earner.index');
    }
}
```

### In View
```blade
@if (auth()->user()->user_type === 'business')
    <!-- Business content -->
@elseif (auth()->user()->user_type === 'earner')
    <!-- Earner content -->
@endif
```

---

## 📝 Logging & Debugging

### Log Messages
```php
Log::info('User created task', ['user_id' => auth()->id(), 'task_id' => $task->id]);
Log::error('Payment failed', ['amount' => $amount, 'reason' => $exception->getMessage()]);
```

### Debug Mode
```php
// In .env
APP_DEBUG=true

// In code
dd($variable); // Dump & die
dump($variable); // Dump without dying
```

### View Error in Laravel
```bash
tail -f storage/logs/laravel.log
```

---

## 🧪 Testing Examples

### Test Wallet Addition
```php
$wallet = $user->businessWallet;
$originalBalance = $wallet->balance;
$wallet->addFunds(100, 'stripe', 'test@example.com');
$this->assertEquals($originalBalance + 100, $wallet->balance);
```

### Test Task Creation
```php
$task = $user->businessTasks()->create([
    'title' => 'Test Task',
    'amount_per_user' => 0.50,
    'target_users' => 100,
    'total_budget' => 50.00,
]);
$this->assertTrue($task->exists);
```

---

## 🔗 URL Helpers

### Generate URLs in Views
```blade
<!-- GET routes -->
<a href="{{ route('business.dashboard') }}">Dashboard</a>
<a href="{{ route('business.wallet') }}">Wallet</a>
<a href="{{ route('business.tasks') }}">Tasks</a>
<a href="{{ route('business.tasks.create') }}">Create Task</a>

<!-- POST routes (need form submission)-->
<form action="{{ route('business.add-funds') }}" method="POST">
    @csrf
    <!-- Form fields -->
</form>
```

### In PHP
```php
$url = route('business.tasks', ['id' => 1]);
// Returns: /business/tasks/1
```

---

## 📦 Composer Dependencies

### Check Installed Packages
```bash
composer show
```

### Install New Package
```bash
composer require vendor/package
```

### Update All Packages
```bash
composer update
```

---

## 📊 Query Performance Tips

### Use Eager Loading
```php
// Instead of: N+1 queries
$tasks = BusinessTask::all();
foreach ($tasks as $task) {
    $user = $task->user; // Queries database each time!
}

// Do this:
$tasks = BusinessTask::with('user')->get();
```

### Use Select Specific Columns
```php
// Get only needed columns
$tasks = BusinessTask::select('id', 'title', 'amount_per_user')->get();
```

### Count Efficiently
```php
// Instead of:
count($user->businessTasks);

// Do this:
$user->businessTasks()->count();
```

---

## 🎯 Key Status Values

### Task Status
- `active` - Accepting submissions
- `paused` - Temporarily stopped
- `completed` - Reached target users
- `cancelled` - Business cancelled task

### Submission Status
- `pending` - Awaiting verification
- `verified` - Approved by admin
- `rejected` - Not approved
- `paid` - Payment processed

---

## 💰 Amount Formatting

### Display Currency in Views
```blade
${{ number_format($amount, 2) }}
<!-- Output: $123.45 -->
```

### Work with Amounts in PHP
```php
$total = 123.456; // decimal
$formatted = number_format($total, 2); // "123.46"

// For database storage
$amount = (float) $request->amount; // Convert to float
```

---

## 🚨 Common Errors & Fixes

### "SQLSTATE[42S22]: Column not found"
**Cause**: Column doesn't exist in database
**Fix**: Check migration was run: `php artisan migrate`

### "View not found"
**Cause**: View file path is wrong
**Fix**: Check file exists in correct location

### "Call to undefined method"
**Cause**: Method doesn't exist on model/controller
**Fix**: Check spelling and class definition

### "CSRF token mismatch"
**Cause**: @csrf not included in form
**Fix**: Add `@csrf` inside all POST/PUT/PATCH/DELETE forms

### "Whoops, looks like something went wrong"
**Cause**: PHP error
**Fix**: Check `storage/logs/laravel.log` and enable `APP_DEBUG=true`

---

## 📚 Documentation Links

- Laravel Docs: https://laravel.com/docs
- Bootstrap: https://getbootstrap.com/docs
- Blade Templates: https://laravel.com/docs/blade
- Eloquent ORM: https://laravel.com/docs/eloquent
- HTTP Requests: https://laravel.com/docs/requests

---

## ✅ Pre-Launch Checklist

- [ ] All migrations run successfully
- [ ] Models have proper relationships
- [ ] Controllers handle all routes
- [ ] Views display correctly
- [ ] Forms submit and validate
- [ ] Wallet functions work
- [ ] Tasks create and post
- [ ] Pagination works
- [ ] Error messages display
- [ ] Success messages show
- [ ] Authorization checks work
- [ ] Database queries optimized
- [ ] No console errors
- [ ] No PHP warnings
- [ ] Mobile responsive
- [ ] All links work
- [ ] Forms CSRF protected

---

**Happy Coding! 🚀**

Questions? Check the documentation files or review the model/controller code!
