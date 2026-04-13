<?php

namespace App\Http\Controllers;

use App\Models\BusinessWallet;
use App\Models\BusinessTask;
use App\Models\TaskSubmission;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class BusinessDashboardController extends Controller
{
    /**
     * Display the business dashboard.
     */
    public function index(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->businessWallet ?? BusinessWallet::create(['user_id' => $user->id]);
        
        // Get tasks statistics
        $activeTasks = $user->businessTasks()->where('status', 'active')->count();
        $completedTasks = $user->businessTasks()->where('status', 'completed')->count();
        $allTasks = $user->businessTasks();
        
        // Get recent tasks
        $recentTasks = $allTasks->orderBy('created_at', 'desc')->take(5)->get();
        
        // Calculate stats
        $totalTasksPosted = $allTasks->count();
        $totalBudget = $allTasks->sum('total_budget');
        $totalSpent = $allTasks->sum('total_spent');
        $totalUsers = $allTasks->sum('completed_users');

        return view('dashboards.business.index', [
            'user' => $user,
            'wallet' => $wallet,
            'activeTasks' => $activeTasks,
            'completedTasks' => $completedTasks,
            'recentTasks' => $recentTasks,
            'totalTasksPosted' => $totalTasksPosted,
            'totalBudget' => $totalBudget,
            'totalSpent' => $totalSpent,
            'totalUsers' => $totalUsers,
        ]);
    }

    /**
     * Show wallet page
     */
    public function wallet(Request $request): View
    {
        $user = $request->user();
        $wallet = $user->businessWallet ?? BusinessWallet::create(['user_id' => $user->id]);

        return view('dashboards.business.wallet', [
            'user' => $user,
            'wallet' => $wallet,
        ]);
    }

    /**
     * Add funds to wallet
     */
    public function addFunds(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:10|max:50000',
            'payment_method' => 'required|in:stripe,paypal,bank_transfer',
            'payment_account' => 'required|string|min:5',
        ]);

        $user = $request->user();
        $wallet = $user->businessWallet;

        // In a real app, you would process payment here
        // For now, we'll just add the funds
        $wallet->addFunds(
            $validated['amount'],
            $validated['payment_method'],
            $validated['payment_account']
        );

        return redirect()->route('business.wallet')
            ->with('success', 'Funds added successfully! Balance: $' . number_format($wallet->balance, 2));
    }

    /**
     * Show tasks page
     */
    public function tasks(Request $request): View
    {
        $user = $request->user();
        $tasks = $user->businessTasks()->orderBy('created_at', 'desc')->paginate(10);
        $wallet = $user->businessWallet;

        return view('dashboards.business.tasks', [
            'user' => $user,
            'tasks' => $tasks,
            'wallet' => $wallet,
        ]);
    }

    /**
     * Show create task form
     */
    public function createTask(): View
    {
        $user = auth()->user();
        $wallet = $user->businessWallet;

        return view('dashboards.business.create-task', [
            'wallet' => $wallet,
        ]);
    }

    /**
     * Store a new task
     */
    public function storeTask(Request $request): RedirectResponse
    {
        $user = $request->user();
        $wallet = $user->businessWallet;

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'type' => 'required|in:app_download,website_visit,survey,registration,custom',
            'app_url' => 'nullable|url',
            'website_url' => 'nullable|url',
            'amount_per_user' => 'required|numeric|min:0.10|max:1000',
            'target_users' => 'required|integer|min:1|max:100000',
            'category' => 'nullable|string|max:100',
            'requirements' => 'nullable|string',
        ]);

        // Calculate total budget
        $totalBudget = $validated['amount_per_user'] * $validated['target_users'];

        // Check wallet balance
        if (!$wallet->hasSufficientBalance($totalBudget)) {
            return back()->withErrors(['balance' => 'Insufficient wallet balance. Required: $' . number_format($totalBudget, 2)]);
        }

        // Deduct funds from wallet
        $wallet->deductFunds($totalBudget);

        // Create task
        $task = $user->businessTasks()->create([
            'title' => $validated['title'],
            'description' => $validated['description'],
            'type' => $validated['type'],
            'app_url' => $validated['app_url'] ?? null,
            'website_url' => $validated['website_url'] ?? null,
            'amount_per_user' => $validated['amount_per_user'],
            'target_users' => $validated['target_users'],
            'total_budget' => $totalBudget,
            'total_spent' => 0,
            'category' => $validated['category'] ?? null,
            'requirements' => $validated['requirements'] ?? null,
            'status' => 'active',
            'starts_at' => now(),
        ]);

        return redirect()->route('business.tasks')
            ->with('success', 'Task posted successfully! Earners can now see and complete your task.');
    }

    /**
     * Show task detail page
     */
    public function showTask(BusinessTask $task): View
    {
        $this->authorize('view', $task);

        $submissions = $task->submissions()->paginate(15);
        $completionPercentage = $task->getCompletionPercentage();

        return view('dashboards.business.task-detail', [
            'task' => $task,
            'submissions' => $submissions,
            'completionPercentage' => $completionPercentage,
        ]);
    }

    /**
     * Pause a task
     */
    public function pauseTask(BusinessTask $task): RedirectResponse
    {
        $this->authorize('update', $task);

        $task->update(['status' => 'paused']);

        return back()->with('success', 'Task paused. Earners cannot submit new responses.');
    }

    /**
     * Resume a task
     */
    public function resumeTask(BusinessTask $task): RedirectResponse
    {
        $this->authorize('update', $task);

        if (!$task->canAcceptSubmissions()) {
            return back()->with('error', 'Cannot resume task. Check budget and target users.');
        }

        $task->update(['status' => 'active']);

        return back()->with('success', 'Task resumed.');
    }
}
