<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Reward;
use App\Models\TrustScore;
use App\Models\TaskSubmission;
use App\Models\BusinessTask;
use App\Models\BusinessWallet;
use App\Services\RewardService;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function __construct(private RewardService $rewardService) {}

    /**
     * Admin dashboard
     */
    public function index()
    {
        $stats = [
            'total_users' => User::count(),
            'active_tasks' => BusinessTask::where('status', 'active')->count(),
            'pending_submissions' => TaskSubmission::where('status', 'pending')->count(),
            'flagged_users' => TrustScore::where('is_flagged', true)->count(),
            'total_spent' => TaskSubmission::where('status', 'paid')->sum('amount_earned'),
        ];

        $recent_submissions = TaskSubmission::with(['user', 'task'])
            ->where('status', 'pending')
            ->orderByDesc('submitted_at')
            ->limit(5)
            ->get();

        $flagged_users = User::whereHas('trustScore', fn($q) => $q->where('is_flagged', true))
            ->with('trustScore')
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact('stats', 'recent_submissions', 'flagged_users'));
    }

    /**
     * List all users
     */
    public function users(Request $request)
    {
        $query = User::with(['trustScore', 'wallet']);

        // Search
        if ($request->filled('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%")
                ->orWhere('referral_code', 'like', "%{$search}%");
        }

        // Filter by trust score
        if ($request->filled('trust_score')) {
            $score = $request->input('trust_score');
            if ($score === 'flagged') {
                $query->whereHas('trustScore', fn($q) => $q->where('is_flagged', true));
            } elseif ($score === 'low') {
                $query->whereHas('trustScore', fn($q) => $q->whereBetween('score', [0, 40]));
            } elseif ($score === 'fair') {
                $query->whereHas('trustScore', fn($q) => $q->whereBetween('score', [41, 60]));
            }
        }

        $users = $query->paginate(20);

        return view('admin.users', compact('users'));
    }

    /**
     * View user details
     */
    public function userDetail(User $user)
    {
        $user->load(['trustScore', 'wallet', 'referrals', 'rewards']);

        $stats = $this->rewardService->getRewardStats($user);
        $rewardHistory = $this->rewardService->getRewardHistory($user, 50);

        return view('admin.user-detail', compact('user', 'stats', 'rewardHistory'));
    }

    /**
     * Rewards management
     */
    public function rewards(Request $request)
    {
        $query = Reward::with('user');

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        // Filter by type
        if ($request->filled('type')) {
            $query->where('type', $request->input('type'));
        }

        $rewards = $query->orderByDesc('created_at')->paginate(20);

        return view('admin.rewards', compact('rewards'));
    }

    /**
     * Approve reward
     */
    public function approveReward(Reward $reward)
    {
        $reward->update(['status' => 'approved']);

        return redirect()->route('admin.rewards')
            ->with('success', 'Reward approved successfully');
    }

    /**
     * Reject reward
     */
    public function rejectReward(Request $request, Reward $reward)
    {
        $request->validate(['reason' => 'required|string']);

        $reward->update([
            'status' => 'rejected',
            'reason' => $request->input('reason'),
        ]);

        return redirect()->route('admin.rewards')
            ->with('success', 'Reward rejected');
    }

    /**
     * Flag user as suspicious
     */
    public function flagUser(Request $request, User $user)
    {
        $request->validate(['reason' => 'required|string']);

        $trustScore = $user->trustScore;
        if ($trustScore) {
            $trustScore->update([
                'is_flagged' => true,
                'flags_reason' => $request->input('reason'),
            ]);
        }

        return redirect()->route('admin.user-detail', $user)
            ->with('success', 'User flagged successfully');
    }

    /**
     * Unflag user
     */
    public function unflagUser(User $user)
    {
        $trustScore = $user->trustScore;
        if ($trustScore) {
            $trustScore->update([
                'is_flagged' => false,
                'flags_reason' => null,
            ]);
        }

        return redirect()->route('admin.user-detail', $user)
            ->with('success', 'User unflagged successfully');
    }

    /**
     * System analytics
     */
    public function analytics()
    {
        $chartData = [
            'users_growth' => User::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->groupBy('date')
                ->orderBy('date', 'asc')
                ->limit(30)
                ->get(),
            'rewards_by_type' => Reward::selectRaw('type, COUNT(*) as count, SUM(points) as total_points')
                ->groupBy('type')
                ->get(),
            'trust_score_distribution' => TrustScore::selectRaw('
                CASE
                    WHEN score >= 80 THEN "Excellent"
                    WHEN score >= 60 THEN "Good"
                    WHEN score >= 40 THEN "Fair"
                    ELSE "Low"
                END as range,
                COUNT(*) as count
            ')
                ->groupBy('range')
                ->get(),
        ];

        return view('admin.analytics', compact('chartData'));
    }
}
