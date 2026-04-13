<?php

namespace App\Http\Controllers;

use App\Models\BusinessTask;
use App\Models\TaskSubmission;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class EarnerDashboardController extends Controller
{
    /**
     * Show earner dashboard overview
     */
    public function index(): View
    {
        $user = auth()->user();
        
        $stats = [
            'balance' => $user->earner_balance ?? 0,
            'total_earned' => TaskSubmission::where('user_id', $user->id)
                ->where('status', 'paid')
                ->sum('amount_earned'),
            'pending_earnings' => TaskSubmission::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'verified'])
                ->sum('amount_earned'),
            'completed_tasks' => TaskSubmission::where('user_id', $user->id)
                ->where('status', 'paid')
                ->count(),
            'active_submissions' => TaskSubmission::where('user_id', $user->id)
                ->where('status', 'pending')
                ->count(),
        ];

        $availableTasks = BusinessTask::where('status', 'active')
            ->whereDoesntHave('submissions', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('user')
            ->latest()
            ->take(6)
            ->get();

        $recentSubmissions = $user->taskSubmissions()
            ->with('task')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.earner.index', [
            'user' => $user,
            'stats' => $stats,
            'availableTasks' => $availableTasks,
            'recentSubmissions' => $recentSubmissions,
        ]);
    }

    /**
     * Show all available tasks for earner
     */
    public function availableTasks(Request $request): View
    {
        $user = auth()->user();
        
        $query = BusinessTask::where('status', 'active')
            ->whereDoesntHave('submissions', function($query) use ($user) {
                $query->where('user_id', $user->id);
            })
            ->with('user');

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        // Filter by category
        if ($request->filled('category')) {
            $query->where('category', $request->category);
        }

        // Filter by amount range
        if ($request->filled('min_amount')) {
            $query->where('amount_per_user', '>=', $request->min_amount);
        }
        if ($request->filled('max_amount')) {
            $query->where('amount_per_user', '<=', $request->max_amount);
        }

        // Search by title
        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . $request->search . '%')
                ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Sort
        $sort = $request->get('sort', 'latest');
        switch ($sort) {
            case 'highest_pay':
                $query->orderBy('amount_per_user', 'desc');
                break;
            case 'lowest_pay':
                $query->orderBy('amount_per_user', 'asc');
                break;
            case 'most_urgent':
                $query->orderBy('target_users', 'desc');
                break;
            default:
                $query->latest();
        }

        $tasks = $query->paginate(12);

        $taskTypes = [
            'app_download' => 'App Download',
            'website_visit' => 'Website Visit',
            'survey' => 'Survey',
            'registration' => 'Registration',
            'custom' => 'Custom Task',
        ];

        $categories = BusinessTask::select('category')
            ->distinct()
            ->pluck('category')
            ->filter();

        return view('dashboards.earner.tasks', [
            'tasks' => $tasks,
            'taskTypes' => $taskTypes,
            'categories' => $categories,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show task details
     */
    public function taskDetail($id): View
    {
        $user = auth()->user();
        $task = BusinessTask::findOrFail($id);

        // Check if user already submitted
        $userSubmitted = $task->submissions()
            ->where('user_id', $user->id)
            ->first();

        return view('dashboards.earner.task-detail', [
            'task' => $task,
            'userSubmitted' => (bool) $userSubmitted,
            'user' => $user,
        ]);
    }

    /**
     * Store task submission
     */
    public function submitTask(Request $request, $taskId): RedirectResponse
    {
        $user = auth()->user();
        $task = BusinessTask::findOrFail($taskId);

        // Validate task can accept submissions
        if (!$task->canAcceptSubmissions()) {
            return back()->with('error', 'This task is no longer accepting submissions.');
        }

        // Check if already submitted
        if ($task->submissions()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'You have already submitted this task.');
        }

        // Validate based on task type
        $rules = $this->getValidationRules($task->type);
        $validated = $request->validate($rules);

        // Process submission data based on task type
        $submissionData = $this->processSubmissionData($validated, $task->type);

        // Create submission
        $submission = $task->submissions()->create([
            'user_id' => $user->id,
            'status' => 'pending',
            'submission_data' => json_encode($submissionData),
            'amount_earned' => $task->amount_per_user,
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Task submitted successfully! Awaiting verification.');
    }

    /**
     * Show earner submissions history
     */
    public function submissions(Request $request): View
    {
        $user = auth()->user();

        $query = $user->taskSubmissions()->with('task');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $submissions = $query->latest()->paginate(15);

        $stats = [
            'total_submitted' => $user->taskSubmissions()->count(),
            'pending' => $user->taskSubmissions()->where('status', 'pending')->count(),
            'verified' => $user->taskSubmissions()->where('status', 'verified')->count(),
            'rejected' => $user->taskSubmissions()->where('status', 'rejected')->count(),
            'paid' => $user->taskSubmissions()->where('status', 'paid')->count(),
            'total_earned' => $user->taskSubmissions()
                ->where('status', 'paid')
                ->sum('amount_earned'),
        ];

        return view('dashboards.earner.submissions', [
            'submissions' => $submissions,
            'stats' => $stats,
        ]);
    }

    /**
     * Show single submission details
     */
    public function submissionDetail($id): View
    {
        $submission = TaskSubmission::findOrFail($id);

        // Authorize user owns this submission
        if ($submission->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        return view('dashboards.earner.submission-detail', [
            'submission' => $submission,
            'task' => $submission->task,
        ]);
    }

    /**
     * Show balance and cashout page
     */
    public function balance(): View
    {
        $user = auth()->user();

        $balanceData = [
            'current_balance' => $user->earner_balance ?? 0,
            'total_earned' => TaskSubmission::where('user_id', $user->id)
                ->where('status', 'paid')
                ->sum('amount_earned'),
            'pending' => TaskSubmission::where('user_id', $user->id)
                ->whereIn('status', ['pending', 'verified'])
                ->sum('amount_earned'),
            'completed_tasks' => TaskSubmission::where('user_id', $user->id)
                ->where('status', 'paid')
                ->count(),
        ];

        $payoutMethods = [
            'bank_transfer' => 'Bank Transfer',
            'paypal' => 'PayPal',
            'wallet' => 'App Wallet',
        ];

        $payoutHistory = TaskSubmission::where('user_id', $user->id)
            ->where('status', 'paid')
            ->latest()
            ->limit(10)
            ->get();

        return view('dashboards.earner.balance', [
            'balanceData' => $balanceData,
            'payoutMethods' => $payoutMethods,
            'payoutHistory' => $payoutHistory,
        ]);
    }

    /**
     * Request cashout/payout
     */
    public function requestCashout(Request $request): RedirectResponse
    {
        $user = auth()->user();

        // Validate request
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:' . ($user->earner_balance ?? 0),
            'payout_method' => 'required|in:bank_transfer,paypal,wallet',
            'payout_account' => 'required|string|min:3|max:255',
        ]);

        // Check minimum balance
        if ($user->earner_balance < 10) {
            return back()->with('error', 'Minimum cashout amount is $10.');
        }

        // Create payout record (this will be processed in Phase 6)
        $user->payoutRequests()->create([
            'amount' => $validated['amount'],
            'payout_method' => $validated['payout_method'],
            'payout_account' => $validated['payout_account'],
            'status' => 'pending',
            'requested_at' => now(),
        ]);

        // Reduce balance
        $user->earner_balance -= $validated['amount'];
        $user->save();

        return back()->with('success', 'Cashout request submitted! Processing typically takes 1-2 business days.');
    }

    /**
     * Show referral system
     */
    public function referrals(): View
    {
        $user = auth()->user();

        $referralStats = [
            'total_referrals' => $user->referrals()->count() ?? 0,
            'active_referrals' => $user->referrals()->where('status', 'active')->count() ?? 0,
            'referral_earnings' => $user->referral_balance ?? 0,
            'referral_link' => route('referral.register', ['ref' => $user->referral_code]),
        ];

        $referralHistory = $user->referrals()
            ->with(['user' => function($q) {
                $q->select('id', 'name', 'email', 'created_at');
            }])
            ->latest()
            ->paginate(10);

        return view('dashboards.earner.referrals', [
            'referralStats' => $referralStats,
            'referralHistory' => $referralHistory,
        ]);
    }

    /**
     * Get validation rules based on task type
     */
    private function getValidationRules($taskType): array
    {
        $rules = [
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:1000',
        ];

        switch ($taskType) {
            case 'app_download':
                $rules['app_screenshot'] = 'required|image|max:5120|mimes:jpeg,png,jpg,gif';
                $rules['installed_screenshot'] = 'required|image|max:5120|mimes:jpeg,png,jpg,gif';
                break;

            case 'website_visit':
                $rules['website_screenshot'] = 'required|image|max:5120|mimes:jpeg,png,jpg,gif';
                $rules['visit_confirmation'] = 'required|string';
                break;

            case 'survey':
                $rules['survey_response'] = 'required|string|min:10';
                $rules['survey_screenshot'] = 'required|image|max:5120|mimes:jpeg,png,jpg,gif';
                break;

            case 'registration':
                $rules['registration_email'] = 'required|email';
                $rules['registration_screenshot'] = 'required|image|max:5120|mimes:jpeg,png,jpg,gif';
                break;

            case 'custom':
                $rules['custom_response'] = 'required|string|min:10';
                $rules['custom_file'] = 'nullable|file|max:10240';
                break;
        }

        return $rules;
    }

    /**
     * Process submission data based on task type
     */
    private function processSubmissionData($data, $taskType): array
    {
        $submissionData = [];

        switch ($taskType) {
            case 'app_download':
                $submissionData = [
                    'app_screenshot' => $data['app_screenshot'] ?? null,
                    'installed_screenshot' => $data['installed_screenshot'] ?? null,
                ];
                break;

            case 'website_visit':
                $submissionData = [
                    'website_screenshot' => $data['website_screenshot'] ?? null,
                    'visit_confirmation' => $data['visit_confirmation'] ?? null,
                ];
                break;

            case 'survey':
                $submissionData = [
                    'survey_response' => $data['survey_response'] ?? null,
                    'survey_screenshot' => $data['survey_screenshot'] ?? null,
                ];
                break;

            case 'registration':
                $submissionData = [
                    'registration_email' => $data['registration_email'] ?? null,
                    'registration_screenshot' => $data['registration_screenshot'] ?? null,
                ];
                break;

            case 'custom':
                $submissionData = [
                    'custom_response' => $data['custom_response'] ?? null,
                    'custom_file' => $data['custom_file'] ?? null,
                ];
                break;
        }

        return $submissionData;
    }
}
