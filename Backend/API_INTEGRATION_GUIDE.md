# 🔌 Business Dashboard - API & Integration Guide

---

## Model Methods Reference

### BusinessWallet Model

#### `addFunds(float $amount, string $paymentMethod, string $paymentAccount): void`
Adds funds to business owner's wallet.

**Parameters:**
- `$amount` - Amount to add (10-50000)
- `$paymentMethod` - 'stripe' | 'paypal' | 'bank_transfer'
- `$paymentAccount` - Email or account identifier

**Example:**
```php
$wallet = auth()->user()->businessWallet;
$wallet->addFunds(500, 'stripe', 'user@example.com');
```

**What happens:**
- Balance increases by $amount
- total_funded increases by $amount
- last_funded_at updates to now
- Records payment method and account

---

#### `deductFunds(float $amount): void`
Deducts funds when business posts a task.

**Parameters:**
- `$amount` - Amount to deduct

**Throws Exception if:**
- Balance < amount

**Example:**
```php
$wallet = auth()->user()->businessWallet;
$wallet->deductFunds(100);
// New balance: $500 - $100 = $400
```

**What happens:**
- Balance decreases by $amount
- total_spent increases by $amount
- Updates updated_at timestamp

---

#### `hasSufficientBalance(float $amount): bool`
Checks if wallet has enough funds.

**Parameters:**
- `$amount` - Amount to check

**Returns:** `true` if balance >= amount, `false` otherwise

**Example:**
```php
if ($wallet->hasSufficientBalance(150)) {
    $wallet->deductFunds(150);
} else {
    // Show "insufficient funds" error
}
```

---

#### `getAvailableBalance(): float`
Returns current wallet balance.

**Returns:** Current balance as float

**Example:**
```php
$balance = $wallet->getAvailableBalance();
echo "Available: $" . number_format($balance, 2);
// Output: Available: $400.00
```

---

### BusinessTask Model

#### `getCompletionPercentage(): float`
Calculates task completion percentage.

**Returns:** Percentage (0-100)

**Example:**
```php
$task = BusinessTask::find(1);
$percentage = $task->getCompletionPercentage();
echo $percentage . "%"; // 45%
```

**Calculation:** (completed_users / target_users) × 100

---

#### `getRemainingUsers(): int`
Returns number of users still needed for task.

**Returns:** Remaining users needed

**Example:**
```php
$remaining = $task->getRemainingUsers();
echo "Need $remaining more users";
```

---

#### `getRemainingBudget(): float`
Returns unspent budget for task.

**Returns:** Remaining budget amount

**Example:**
```php
$remaining = $task->getRemainingBudget();
if ($remaining > 0) {
    echo "Budget available: $$remaining";
}
```

---

#### `canAcceptSubmissions(): bool`
Checks if task is ready to accept submissions.

**Returns:** `true` if task can accept submissions

**Validates:**
- Task status is 'active'
- completed_users < target_users (not full)
- remaining_budget > 0

**Example:**
```php
if ($task->canAcceptSubmissions()) {
    // Show submit button to earner
} else {
    // Disable submit button
}
```

---

#### `completeSubmission(): void`
Called when a submission is verified. Increments completion counter.

**What happens:**
- Increments completed_users by 1
- Increments total_spent by amount_per_user
- If completed_users == target_users, sets status to 'completed'

**Example:**
```php
$submission = TaskSubmission::find(1);
$submission->verify(); // This internally calls task->completeSubmission()
```

---

### TaskSubmission Model

#### `verify(): void`
Marks submission as verified and approves earner for payment.

**What happens:**
- Sets status to 'verified'
- Records verified_at timestamp
- Increments task's completed_users
- Increments task's total_spent

**Example:**
```php
$submission = TaskSubmission::find(1);
$submission->verify();
// Earner now eligible for payment
```

---

#### `reject(string $reason): void`
Rejects a submission with reason.

**Parameters:**
- `$reason` - Why submission was rejected

**What happens:**
- Sets status to 'rejected'
- Stores rejection reason
- Task's completed_users NOT incremented
- Earner can resubmit

**Example:**
```php
$submission = TaskSubmission::find(1);
$submission->reject('Screenshot quality too low');
```

---

#### `markAsPaid(): void`
Marks submission as paid to earner.

**What happens:**
- Sets status to 'paid'
- Records paid_at timestamp
- Marks completion of payment cycle

**Example:**
```php
$submission = TaskSubmission::find(1);
$submission->markAsPaid();
// Payment processed, record created
```

---

#### `getStatusBadge(): string`
Returns HTML badge for status display.

**Returns:** HTML `<span>` with colored badge

**Status Colors:**
- pending → yellow
- verified → blue
- rejected → red
- paid → green

**Example:**
```php
<td>{!! $submission->getStatusBadge() !!}</td>
// Renders: <span class="badge bg-warning">Pending</span>
```

---

## Controller Methods Reference

### BusinessDashboardController

#### `index(): View`
Main dashboard page with overview statistics.

**Returns:** View with:
- `user` - Authenticated business user
- `wallet` - User's wallet data
- `activeTasks` - Count of active tasks
- `completedTasks` - Count of completed tasks
- `recentTasks` - Last 5 tasks with pagination
- `totalTasksPosted` - Total tasks created
- `totalBudget` - Sum of all task budgets
- `totalSpent` - Total spent on all tasks
- `totalUsers` - Sum of all target users

**Route:** `GET /business/dashboard`

---

#### `wallet(): View`
Wallet management page.

**Returns:** View with:
- `user` - Authenticated user
- `wallet` - Wallet data
  - Current balance
  - Total funded
  - Total spent
  - Payment method
  - Last funded date

**Route:** `GET /business/wallet`

---

#### `addFunds(Request $request): RedirectResponse`
Processes fund addition request.

**Validates:**
- `amount` - Required, numeric, min:10, max:50000
- `payment_method` - Required, in:stripe,paypal,bank_transfer
- `payment_account` - Required, min:3, max:255

**Process:**
1. Validates input
2. Calls `wallet->addFunds($amount, $method, $account)`
3. Redirects with success message

**Route:** `POST /business/add-funds`

**Example Request:**
```json
{
    "amount": 500,
    "payment_method": "stripe",
    "payment_account": "user@example.com"
}
```

---

#### `createTask(): View`
Shows task creation form.

**Returns:** View with:
- `wallet` - For displaying available balance
- `taskTypes` - Available task types

**Route:** `GET /business/tasks/create`

---

#### `storeTask(Request $request): RedirectResponse`
Creates and posts a new task.

**Validates:**
- `title` - Required, string, max:255
- `description` - Required, string
- `type` - Required, in:app_download,website_visit,survey,registration,custom
- `app_url` - Required if type is app_download, URL format
- `website_url` - Required if type is website_visit, URL format
- `amount_per_user` - Required, numeric, min:0.10, max:1000
- `target_users` - Required, integer, min:1, max:100000
- `category` - Required, string, max:100
- `requirements` - Required, string

**Process:**
1. Validates all inputs
2. Calculates total_budget = amount_per_user × target_users
3. Checks if wallet has sufficient balance
4. Deducts budget from wallet
5. Creates task record
6. Redirects to tasks list

**Route:** `POST /business/tasks`

**Example Request:**
```json
{
    "title": "Download MyApp",
    "description": "Download and install MyApp from Play Store",
    "type": "app_download",
    "app_url": "https://play.google.com/store/apps/details?id=com.myapp",
    "amount_per_user": 0.50,
    "target_users": 100,
    "category": "mobile_app",
    "requirements": "Android device, must open app and register"
}
```

---

#### `tasks(): View`
Lists all business tasks with pagination.

**Returns:** View with:
- `tasks` - Paginated task list (15 per page)
- Each task includes:
  - Title, description, type
  - Amount per user
  - Completed/Target users
  - Budget and spent amounts
  - Completion percentage
  - Status
  - Created date

**Route:** `GET /business/tasks`

---

#### `showTask($id): View`
Shows task details and submissions.

**Parameters:**
- `$id` - Task ID

**Returns:** View with:
- `task` - Full task details
- `submissions` - Paginated submissions (10 per page)
  - Each shows earner, status, amount, dates

**Authorization:** User must own the task

**Route:** `GET /business/tasks/{id}`

---

#### `pauseTask($id): RedirectResponse`
Pauses a task (stops accepting submissions).

**Parameters:**
- `$id` - Task ID

**Process:**
1. Finds task
2. Authorizes user owns task
3. Sets status to 'paused'
4. Redirects with success message

**Route:** `POST /business/tasks/{id}/pause`

---

#### `resumeTask($id): RedirectResponse`
Resumes a paused task.

**Parameters:**
- `$id` - Task ID

**Validates:**
- Task is paused
- Task not completed
- Task has remaining users
- Task has remaining budget

**Process:**
1. Finds task
2. Checks conditions
3. Sets status back to 'active'
4. Redirects with success message

**Route:** `POST /business/tasks/{id}/resume`

---

## Database Query Examples

### Get Business User's Wallet Balance
```php
$balance = auth()->user()->businessWallet->balance;
```

### Get All Tasks for Business User
```php
$tasks = auth()->user()->businessTasks()
    ->where('status', 'active')
    ->get();
```

### Get Submissions for a Task
```php
$submissions = $task->submissions()
    ->where('status', 'verified')
    ->paginate(10);
```

### Get Total Spent by User
```php
$totalSpent = auth()->user()->businessTasks()
    ->sum('total_spent');
```

### Get Pending Submissions
```php
$pending = TaskSubmission::where('status', 'pending')
    ->where('task_id', $taskId)
    ->get();
```

### Get Completed Tasks
```php
$completed = auth()->user()->businessTasks()
    ->where('status', 'completed')
    ->count();
```

---

## Form Validation Rules

### Add Funds Form
```php
[
    'amount' => 'required|numeric|min:10|max:50000',
    'payment_method' => 'required|in:stripe,paypal,bank_transfer',
    'payment_account' => 'required|string|min:3|max:255',
]
```

### Create Task Form
```php
[
    'title' => 'required|string|max:255',
    'description' => 'required|string',
    'type' => 'required|in:app_download,website_visit,survey,registration,custom',
    'app_url' => 'required_if:type,app_download|url',
    'website_url' => 'required_if:type,website_visit|url',
    'amount_per_user' => 'required|numeric|min:0.10|max:1000',
    'target_users' => 'required|integer|min:1|max:100000',
    'category' => 'required|string|max:100',
    'requirements' => 'required|string',
]
```

---

## Response Examples

### Dashboard Stats Response
```json
{
    "available_balance": 450.00,
    "active_tasks": 3,
    "total_users": 250,
    "total_budget": 500.00,
    "total_spent": 50.00,
    "completed_tasks": 1
}
```

### Task Creation Success
```json
{
    "message": "Task created and posted successfully!",
    "task_id": 42,
    "budget_deducted": 50.00,
    "new_balance": 450.00
}
```

### Task Details Response
```json
{
    "task": {
        "id": 42,
        "title": "Download MyApp",
        "description": "...",
        "type": "app_download",
        "amount_per_user": 0.50,
        "target_users": 100,
        "completed_users": 45,
        "completion_percentage": 45,
        "status": "active",
        "total_budget": 50.00,
        "total_spent": 22.50
    },
    "submissions": {
        "total": 50,
        "pending": 5,
        "verified": 45,
        "rejected": 0,
        "paid": 40
    }
}
```

---

## Error Handling

### Insufficient Balance
```php
try {
    $wallet->deductFunds(1000);
} catch (Exception $e) {
    return back()->with('error', 'Insufficient balance in wallet');
}
```

### Invalid Task
```php
if (!$task || $task->user_id !== auth()->id()) {
    return abort(403, 'Unauthorized');
}
```

### Validation Errors
```php
if ($validator->fails()) {
    return back()->withErrors($validator)
        ->withInput();
}
```

---

## Real-World Workflow Example

```php
// 1. Business owner adds funds
$wallet = auth()->user()->businessWallet;
$wallet->addFunds(100, 'stripe', 'owner@example.com');
// Balance: $100

// 2. Create a task
$task = auth()->user()->businessTasks()->create([
    'title' => 'Download App',
    'description' => 'Download MyApp and create account',
    'type' => 'app_download',
    'app_url' => 'https://...',
    'amount_per_user' => 0.50,
    'target_users' => 50,
    'total_budget' => 25.00,
]);

// 3. Deduct budget
$wallet->deductFunds(25.00);
// Balance: $75

// 4. Earner submits task
$submission = $task->submissions()->create([
    'user_id' => $earner->id,
    'status' => 'pending',
    'amount_earned' => 0.50,
]);

// 5. Business owner verifies submission
$submission->verify();
// Task: completed_users: 1, total_spent: 0.50
// Balance: $75 (no further deduction)

// 6. Payment processed
$submission->markAsPaid();
// Earner receives $0.50

// 7. Task completes when users reach 50
if ($task->getCompletionPercentage() === 100) {
    // Task status auto-set to 'completed'
    // Total balance: $75 (original $100 - $25 budget)
}
```

---

## Integration Checklist

- [ ] Models imported in controller
- [ ] Routes defined in `routes/web.php`
- [ ] Middleware protection applied (auth)
- [ ] Validation rules configured
- [ ] Error handling implemented
- [ ] Success/error messages displayed
- [ ] Authorization checks in place
- [ ] Database relationships configured
- [ ] Views created and linked
- [ ] Forms submit to correct routes
- [ ] Data persisted correctly

---

## Performance Tips

1. **Use eager loading** to avoid N+1 queries:
   ```php
   $tasks = $user->businessTasks()->with('submissions')->paginate();
   ```

2. **Cache dashboard stats** if many tasks:
   ```php
   $stats = cache()->remember('business_stats_'.$user->id, 3600, function() {
       return [/* stats */];
   });
   ```

3. **Index frequently queried columns**:
   - user_id
   - status
   - created_at

4. **Paginate large result sets**:
   ```php
   $tasks->paginate(15);
   ```

---

This guide provides complete reference for integrating with the Business Dashboard system. All methods are production-ready!
