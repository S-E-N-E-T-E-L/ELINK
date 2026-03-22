<?php

namespace App\Http\Controllers;

use App\Models\TaskSubmission;
use App\Models\User;
use App\Models\PayoutRequest;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminSubmissionController extends Controller
{
    /**
     * Show admin dashboard
     */
    public function dashboard(): View
    {
        $stats = [
            'pending_submissions' => TaskSubmission::where('status', 'pending')->count(),
            'verified_submissions' => TaskSubmission::where('status', 'verified')->count(),
            'rejected_submissions' => TaskSubmission::where('status', 'rejected')->count(),
            'paid_submissions' => TaskSubmission::where('status', 'paid')->count(),
            'pending_payouts' => PayoutRequest::where('status', 'pending')->count(),
            'total_users' => User::count(),
            'total_businesses' => User::where('user_type', 'business')->count(),
            'total_earners' => User::where('user_type', 'earner')->count(),
        ];

        // Recent pending submissions
        $recentSubmissions = TaskSubmission::where('status', 'pending')
            ->with('user', 'task')
            ->latest()
            ->take(10)
            ->get();

        // Recent payout requests
        $pendingPayouts = PayoutRequest::where('status', 'pending')
            ->with('user')
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', [
            'stats' => $stats,
            'recentSubmissions' => $recentSubmissions,
            'pendingPayouts' => $pendingPayouts,
        ]);
    }

    /**
     * Show all submissions with filters
     */
    public function submissions(Request $request): View
    {
        $query = TaskSubmission::with('user', 'task');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }
        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        // Search by task or user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('task', function($q) use ($search) {
                $q->where('title', 'like', "%{$search}%");
            })->orWhereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $query->orderBy($sortBy, $sortOrder);

        $submissions = $query->paginate(15);

        return view('admin.submissions.index', [
            'submissions' => $submissions,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show submission details for review
     */
    public function submissionDetail($id): View
    {
        $submission = TaskSubmission::with('user', 'task', 'task.user')->findOrFail($id);

        // Get task requirements for reference
        $requirements = json_decode($submission->task->requirements, true) ?? [];

        return view('admin.submissions.detail', [
            'submission' => $submission,
            'requirements' => $requirements,
        ]);
    }

    /**
     * Verify and approve a submission
     */
    public function approveSubmission(Request $request, $id): RedirectResponse
    {
        $submission = TaskSubmission::findOrFail($id);

        if ($submission->status !== 'pending') {
            return back()->with('error', 'Only pending submissions can be approved.');
        }

        $submission->update([
            'status' => 'verified',
            'verified_at' => now(),
            'verified_by' => auth()->id(),
            'verification_notes' => $request->input('verification_notes'),
        ]);

        // Update earner balance with verified amount
        $earner = $submission->user;
        $earner->increment('earner_balance', $submission->amount_earned);

        return back()->with('success', 'Submission approved and earner balance updated!');
    }

    /**
     * Reject a submission
     */
    public function rejectSubmission(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $submission = TaskSubmission::findOrFail($id);

        if ($submission->status !== 'pending') {
            return back()->with('error', 'Only pending submissions can be rejected.');
        }

        $submission->update([
            'status' => 'rejected',
            'rejection_reason' => $request->rejection_reason,
            'rejected_at' => now(),
            'rejected_by' => auth()->id(),
        ]);

        return back()->with('success', 'Submission rejected and earner notified!');
    }

    /**
     * Show payout requests
     */
    public function payouts(Request $request): View
    {
        $query = PayoutRequest::with('user');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by payout method
        if ($request->filled('payout_method')) {
            $query->where('payout_method', $request->payout_method);
        }

        // Search by user
        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $payouts = $query->latest()->paginate(15);

        return view('admin.payouts.index', [
            'payouts' => $payouts,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show payout detail
     */
    public function payoutDetail($id): View
    {
        $payout = PayoutRequest::with('user')->findOrFail($id);

        // Get user's recent submissions for context
        $recentSubmissions = TaskSubmission::where('user_id', $payout->user_id)
            ->where('status', 'paid')
            ->latest()
            ->take(10)
            ->get();

        return view('admin.payouts.detail', [
            'payout' => $payout,
            'recentSubmissions' => $recentSubmissions,
        ]);
    }

    /**
     * Process a payout
     */
    public function processPayout(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'transaction_id' => 'required|string|unique:payout_requests,transaction_id,' . $id,
        ]);

        $payout = PayoutRequest::findOrFail($id);

        if ($payout->status !== 'pending') {
            return back()->with('error', 'Only pending payouts can be processed.');
        }

        // Deduct from earner balance (should already be deducted on request, but ensure it)
        $earner = $payout->user;
        if ($earner->earner_balance >= $payout->amount) {
            $earner->decrement('earner_balance', $payout->amount);
        }

        $payout->markAsProcessed($request->transaction_id);

        return back()->with('success', 'Payout processed successfully!');
    }

    /**
     * Reject a payout
     */
    public function rejectPayout(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $payout = PayoutRequest::findOrFail($id);

        if ($payout->status !== 'pending') {
            return back()->with('error', 'Only pending payouts can be rejected.');
        }

        // Refund the amount back to earner
        $earner = $payout->user;
        $earner->increment('earner_balance', $payout->amount);

        $payout->markAsFailed();
        $payout->update(['rejection_reason' => $request->rejection_reason]);

        return back()->with('success', 'Payout rejected and amount refunded!');
    }

    /**
     * Show users management
     */
    public function users(Request $request): View
    {
        $query = User::query();

        // Filter by user type
        if ($request->filled('user_type')) {
            $query->where('user_type', $request->user_type);
        }

        // Filter by status
        if ($request->filled('status')) {
            if ($request->status === 'active') {
                $query->whereNull('suspended_at');
            } else if ($request->status === 'suspended') {
                $query->whereNotNull('suspended_at');
            }
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
        }

        $users = $query->latest()->paginate(20);

        return view('admin.users.index', [
            'users' => $users,
            'filters' => $request->all(),
        ]);
    }

    /**
     * Show user details
     */
    public function userDetail($id): View
    {
        $user = User::with('taskSubmissions', 'businessTasks', 'payoutRequests')->findOrFail($id);

        $stats = [
            'submissions_count' => $user->taskSubmissions()->count(),
            'verified_submissions' => $user->taskSubmissions()->where('status', 'verified')->count(),
            'rejected_submissions' => $user->taskSubmissions()->where('status', 'rejected')->count(),
            'total_earned' => $user->taskSubmissions()->where('status', 'paid')->sum('amount_earned'),
            'current_balance' => $user->earner_balance,
            'tasks_posted' => $user->businessTasks()->count(),
        ];

        return view('admin.users.detail', [
            'user' => $user,
            'stats' => $stats,
        ]);
    }

    /**
     * Suspend a user
     */
    public function suspendUser(Request $request, $id): RedirectResponse
    {
        $request->validate([
            'suspension_reason' => 'required|string|max:500',
        ]);

        $user = User::findOrFail($id);

        $user->update([
            'suspended_at' => now(),
            'suspension_reason' => $request->suspension_reason,
        ]);

        return back()->with('success', 'User suspended successfully!');
    }

    /**
     * Unsuspend a user
     */
    public function unsuspendUser($id): RedirectResponse
    {
        $user = User::findOrFail($id);

        $user->update([
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        return back()->with('success', 'User unsuspended successfully!');
    }

    /**
     * Show analytics
     */
    public function analytics(): View
    {
        // Submissions by status
        $submissionsByStatus = TaskSubmission::selectRaw('status, count(*) as count')
            ->groupBy('status')
            ->pluck('count', 'status');

        // Submissions by date (last 30 days)
        $submissionsByDate = TaskSubmission::selectRaw('DATE(created_at) as date, count(*) as count')
            ->where('created_at', '>=', now()->subDays(30))
            ->groupBy('date')
            ->orderBy('date')
            ->pluck('count', 'date');

        // Top earners (by earnings)
        $topEarners = User::where('user_type', 'earner')
            ->with('taskSubmissions')
            ->withCount('taskSubmissions')
            ->withSum('taskSubmissions', 'amount_earned')
            ->orderByDesc('task_submissions_sum_amount_earned')
            ->take(10)
            ->get();

        // Top businesses (by tasks posted)
        $topBusinesses = User::where('user_type', 'business')
            ->with('businessTasks')
            ->withCount('businessTasks')
            ->orderByDesc('business_tasks_count')
            ->take(10)
            ->get();

        // Revenue data
        $totalEarned = TaskSubmission::where('status', 'paid')->sum('amount_earned');
        $totalPaid = PayoutRequest::where('status', 'processed')->sum('amount');
        $totalPending = PayoutRequest::where('status', 'pending')->sum('amount');

        return view('admin.analytics', [
            'submissionsByStatus' => $submissionsByStatus,
            'submissionsByDate' => $submissionsByDate,
            'topEarners' => $topEarners,
            'topBusinesses' => $topBusinesses,
            'totalEarned' => $totalEarned,
            'totalPaid' => $totalPaid,
            'totalPending' => $totalPending,
        ]);
    }
}
