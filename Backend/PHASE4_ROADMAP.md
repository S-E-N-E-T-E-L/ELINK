# 📋 Next Phases Implementation Roadmap

---

## Phase 4: Earner Dashboard - Task Browsing & Submission ⏳

### Overview
Enable earners to browse available tasks posted by businesses and submit completed work for payment.

---

### 4.1 Earner Task Listing Page

#### New Controller Method: `EarnerDashboardController@availableTasks()`
```php
// Shows all active tasks not yet completed by this earner
public function availableTasks(Request $request)
{
    $tasks = BusinessTask::where('status', 'active')
        ->whereDoesntHave('submissions', function($query) {
            $query->where('user_id', auth()->id());
        })
        ->with('user')
        ->paginate(12);

    return view('dashboards.earner.tasks', [
        'tasks' => $tasks,
        'filters' => request(['category', 'type', 'min_amount', 'max_amount']),
    ]);
}
```

#### New View: `resources/views/dashboards/earner/tasks.blade.php`
**Features:**
- Grid/List toggle view
- Search by title
- Filter by:
  - Task type (app_download, website_visit, survey, registration, custom)
  - Category
  - Amount range ($0.10 - $100+)
  - Most recent / Highest paying
- Task cards showing:
  - Title, description snippet
  - Amount ($)
  - Task type badge
  - Progress bar (% completion)
  - Remaining users
  - "View Details" button
- Pagination (12 per page)

#### Design Specs:
- 3-column grid on desktop (768px breakpoint)
- Card styling: matching business dashboard
- Color coding for task types
- Progress visualization
- Mobile responsive

**Estimated Lines of Code:** 280-320 lines

---

### 4.2 Task Detail Page for Earners

#### New Controller Method: `EarnerDashboardController@taskDetail($id)`
```php
public function taskDetail($id)
{
    $task = BusinessTask::findOrFail($id);
    
    // Check if earner already submitted
    $userSubmission = $task->submissions()
        ->where('user_id', auth()->id())
        ->first();
    
    // Check if task full
    $canSubmit = $task->canAcceptSubmissions() && !$userSubmission;

    return view('dashboards.earner.task-detail', [
        'task' => $task,
        'canSubmit' => $canSubmit,
        'userSubmission' => $userSubmission,
        'completionPercentage' => $task->getCompletionPercentage(),
        'remainingUsers' => $task->getRemainingUsers(),
    ]);
}
```

#### New View: `resources/views/dashboards/earner/task-detail.blade.php`
**Sections:**
- Task header:
  - Title, business owner, amount
  - Task type, category
  - Completion % progress bar
- Task description
- Requirements checklist
- App/Website URL (clickable)
- Number of remaining users needed
- Submit button (or status if already submitted)
- Business owner info
- Task timeline (created, deadline if any)
- Terms & conditions

**Conditional Display:**
- If earner completed: Show "You've already submitted this task" + submission status
- If task full: Show "This task has reached target users"
- If can submit: Show submit button

**Estimated Lines of Code:** 350-400 lines

---

### 4.3 Task Submission Form

#### New View (Within task-detail.blade.php): Submission Modal/Section
**Inputs Based on Task Type:**

**For app_download:**
- Upload screenshot of app download
- Upload screenshot of installed app

**For website_visit:**
- Screenshot of website visit
- Duration confirmation

**For survey:**
- Survey form questions
- File upload if required

**For registration:**
- Screenshot showing registration
- Email verification

**For custom:**
- Custom text input
- Optional file upload

**Submit Button:**
- Validation before submission
- Success confirmation
- Error handling

**Estimated Lines of Code:** 200-250 lines

---

### 4.4 Submission Processing

#### New Controller Method: `TaskSubmissionController@store(Request $request, $taskId)`
```php
public function store(Request $request, $taskId)
{
    $task = BusinessTask::findOrFail($taskId);
    
    // Check if can submit
    if (!$task->canAcceptSubmissions()) {
        return back()->with('error', 'Task no longer accepting submissions');
    }
    
    // Check if already submitted
    if ($task->submissions()->where('user_id', auth()->id())->exists()) {
        return back()->with('error', 'Already submitted this task');
    }
    
    // Validate based on task type
    $rules = $this->getValidationRules($task->type);
    $validated = $request->validate($rules);
    
    // Handle file uploads
    $submissionData = $this->processSubmissionData($validated, $task->type);
    
    // Create submission
    $submission = $task->submissions()->create([
        'user_id' => auth()->id(),
        'status' => 'pending',
        'submission_data' => json_encode($submissionData),
        'amount_earned' => $task->amount_per_user,
        'submitted_at' => now(),
    ]);
    
    return back()->with('success', 'Task submitted! Awaiting verification.');
}
```

---

### 4.5 Earner Submissions History Page

#### New Controller Method: `EarnerDashboardController@submissions()`
```php
public function submissions()
{
    $submissions = auth()->user()->taskSubmissions()
        ->with('task')
        ->latest()
        ->paginate(15);

    $stats = [
        'total_submitted' => auth()->user()->taskSubmissions()->count(),
        'pending' => auth()->user()->taskSubmissions()->where('status', 'pending')->count(),
        'verified' => auth()->user()->taskSubmissions()->where('status', 'verified')->count(),
        'rejected' => auth()->user()->taskSubmissions()->where('status', 'rejected')->count(),
        'paid' => auth()->user()->taskSubmissions()->where('status', 'paid')->count(),
        'total_earned' => auth()->user()->taskSubmissions()
            ->where('status', 'paid')
            ->sum('amount_earned'),
    ];

    return view('dashboards.earner.submissions', [
        'submissions' => $submissions,
        'stats' => $stats,
    ]);
}
```

#### New View: `resources/views/dashboards/earner/submissions.blade.php`
**Features:**
- Summary stats:
  - Total submitted
  - Pending (yellow)
  - Verified (blue)
  - Rejected (red)
  - Paid (green)
  - Total earned
- Submissions table:
  - Task title (clickable)
  - Amount earned
  - Status badge
  - Submitted date
  - Verified date (if applicable)
  - Rejection reason (if applicable)
  - Actions (view, resubmit if rejected)
- Filter by status
- Sort by date (newest first)

**Estimated Lines of Code:** 300-350 lines

---

## Phase 5: Admin Verification Interface ⏳

### Overview
Admin can verify/reject task submissions and process payments to earners.

---

### 5.1 Admin Dashboard Enhancement

#### New Controller: `AdminDashboardController`
```php
// Methods:
- index() - Admin overview with pending submissions
- pendingSubmissions() - List all pending for verification
- submissionDetail($id) - View submission details
- verifySubmission($id) - Approve submission
- rejectSubmission(Request $request, $id) - Reject with reason
- payoutReport() - Generate payout summary
```

#### New Views:
- `resources/views/admin/dashboard.blade.php`
- `resources/views/admin/submissions/pending.blade.php`
- `resources/views/admin/submissions/detail.blade.php`
- `resources/views/admin/payouts/report.blade.php`

---

### 5.2 Submission Verification Workflow

**Admin Reviews:**
1. Submission content
2. Screenshots/evidence
3. Task requirements met?
4. Screenshot quality
5. Fraud indicators

**Actions:**
- Verify (approve for payment)
- Reject (with reason)
- Request revision
- Flag for review

---

## Phase 6: Payment Processing & Payouts ⏳

### Overview
Integrate payment gateways and process payouts to earners.

---

### 6.1 Payment Integration

**For Earners (Incoming Payments):**
```php
// When submission marked as paid:
$submission->markAsPaid();

// Trigger payment:
PaymentService::payEarner(
    earner: $earner,
    amount: $submission->amount_earned,
    method: $earner->preferred_payout_method // bank_transfer, paypal, wallet
);
```

**For Businesses (Outgoing Payments):**
```php
// When adding funds:
PaymentService::chargeBusiness(
    business: $business,
    amount: $amount,
    method: 'stripe' // or paypal, bank_transfer
);
```

---

### 6.2 Payment Gateway Integration

**Stripe Setup:**
```php
// app/Services/StripePaymentService.php
public function chargeCard($amount, $cardToken)
{
    return Stripe\Charge::create([
        'amount' => $amount * 100,
        'currency' => 'usd',
        'source' => $cardToken,
    ]);
}
```

**PayPal Setup:**
```php
// app/Services/PayPalPaymentService.php
public function chargeAccount($amount, $paypalEmail)
{
    // PayPal API integration
}
```

---

## Phase 7: Analytics & Reporting ⏳

### Overview
Provide insights into task performance and earning trends.

---

### 7.1 Business Analytics

**Dashboard Charts:**
- Task performance (completion rate over time)
- Spending trends
- Cost per user analysis
- ROI calculations
- User retention

**Export Reports:**
- CSV/PDF task reports
- Spending summaries
- User performance

---

### 7.2 Earner Analytics

**Profile Insights:**
- Total earnings
- Earning trend chart
- Task categories completed
- Completion rate
- Estimated monthly earnings

---

## Implementation Priority Order

```
1. Phase 4.1: Earner Task Listing
   └─ Core feature: Let earners see available tasks
   
2. Phase 4.2: Task Details
   └─ Display full task information
   
3. Phase 4.3: Submission Forms
   └─ Enable task submission
   
4. Phase 4.4: Submission Processing
   └─ Handle submission creation & validation
   
5. Phase 4.5: Submissions History
   └─ Track earner submissions
   
6. Phase 5: Admin Verification
   └─ Manual approval workflow
   
7. Phase 6: Payment Processing
   └─ Real money transactions
   
8. Phase 7: Analytics
   └─ Performance insights
```

---

## File Structure for Phase 4

```
app/
  Http/
    Controllers/
      EarnerDashboardController.php (NEW) ← 400+ lines
      TaskSubmissionController.php (NEW) ← 300+ lines

resources/
  views/
    dashboards/
      earner/
        tasks.blade.php (NEW) ← 280-320 lines
        task-detail.blade.php (NEW) ← 350-400 lines
        submissions.blade.php (NEW) ← 300-350 lines

routes/
  web.php ← Update: Add earner routes

database/
  migrations/
    2026_03_13_000001_add_submission_fields.php (NEW) ← If needed
```

---

## Database Changes Needed for Phase 4

### TaskSubmission Table Extensions (If Needed)
```sql
ALTER TABLE task_submissions ADD COLUMN (
    screenshots JSON NULL,
    verification_notes TEXT NULL,
    verified_by_admin_id BIGINT UNSIGNED NULL,
    revision_requested BOOLEAN DEFAULT FALSE
);
```

---

## Routes to Add

```php
// Earner routes
Route::middleware(['auth', 'earner'])->group(function () {
    Route::get('/earner/tasks', [EarnerDashboardController::class, 'availableTasks'])->name('earner.tasks');
    Route::get('/earner/tasks/{id}', [EarnerDashboardController::class, 'taskDetail'])->name('earner.task-detail');
    Route::post('/earner/tasks/{id}/submit', [TaskSubmissionController::class, 'store'])->name('earner.submit-task');
    Route::get('/earner/submissions', [EarnerDashboardController::class, 'submissions'])->name('earner.submissions');
    Route::get('/earner/submissions/{id}', [EarnerDashboardController::class, 'submissionDetail'])->name('earner.submission-detail');
});

// Admin routes
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/submissions/pending', [AdminSubmissionController::class, 'pending'])->name('admin.submissions.pending');
    Route::post('/admin/submissions/{id}/verify', [AdminSubmissionController::class, 'verify'])->name('admin.submissions.verify');
    Route::post('/admin/submissions/{id}/reject', [AdminSubmissionController::class, 'reject'])->name('admin.submissions.reject');
});
```

---

## Testing Checklist for Phase 4

- [ ] Earner can view all active tasks
- [ ] Tasks filter by category, type, amount
- [ ] Cannot submit same task twice
- [ ] Cannot submit if task full
- [ ] Submission data saved correctly
- [ ] Submission status tracked
- [ ] Earner can view submission history
- [ ] Can view submission details
- [ ] Rejection reasons display correctly
- [ ] Verified submissions show correctly
- [ ] Can resubmit rejected tasks
- [ ] Pagination works on all listing pages

---

## Estimated Development Time

| Phase | Feature | Estimated Hours |
|-------|---------|-----------------|
| 4.1 | Task Listing | 4-5 hours |
| 4.2 | Task Details | 3-4 hours |
| 4.3 | Submission Forms | 5-6 hours |
| 4.4 | Submission Processing | 4-5 hours |
| 4.5 | Submissions History | 3-4 hours |
| **Phase 4 Total** | Earner Dashboard | **19-24 hours** |
| 5 | Admin Verification | 8-10 hours |
| 6 | Payment Processing | 12-15 hours |
| 7 | Analytics | 10-12 hours |

---

## Success Metrics for Phase 4

✅ Earners can browse available tasks  
✅ Earners can submit tasks with evidence  
✅ Submissions saved to database  
✅ Status tracking works  
✅ Earners can view their history  
✅ Admins can verify submissions  
✅ Payments processed on verification  
✅ All user interactions logged  

---

## Questions Before Starting Phase 4?

1. Should earners be able to withdraw earnings immediately or after minimum amount?
2. Do we want instant verification or manual admin review?
3. Should tasks auto-verify with AI detection, or manual only?
4. What evidence is required for each task type?
5. Should earners see business owner reviews/ratings?

---

**Status: READY FOR PHASE 4 IMPLEMENTATION** 🚀

All Phase 3 components are stable and production-ready!
