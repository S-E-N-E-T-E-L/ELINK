<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FraudFlag;
use App\Models\UserTrustScore;
use App\Models\InviteLog;
use App\Models\DeviceFingerprint;
use App\Services\TrustScoreCalculator;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class AdminFraudController extends Controller
{
    protected $trustCalculator;

    public function __construct(TrustScoreCalculator $trustCalculator)
    {
        $this->trustCalculator = $trustCalculator;
        $this->middleware('auth');
        $this->middleware(function ($request, $next) {
            if (!auth()->user()->is_admin) {
                return redirect('/')->with('error', 'Unauthorized access');
            }
            return $next($request);
        });
    }

    /**
     * Dashboard - Overview of fraud detection system
     */
    public function index(): View
    {
        $stats = [
            'total_users' => User::count(),
            'high_risk_users' => UserTrustScore::where('status', 'high_risk')->count(),
            'suspicious_users' => UserTrustScore::where('status', 'suspicious')->count(),
            'active_fraud_flags' => FraudFlag::where('status', 'active')->count(),
            'total_fraud_flags' => FraudFlag::count(),
            'users_flagged' => FraudFlag::distinct()->count('user_id'),
        ];

        $recentFlags = FraudFlag::with('user')
            ->where('status', 'active')
            ->latest()
            ->limit(10)
            ->get();

        $highRiskUsers = UserTrustScore::with('user')
            ->where('status', 'high_risk')
            ->latest('last_calculated_at')
            ->limit(10)
            ->get();

        return view('admin.fraud.index', [
            'stats' => $stats,
            'recent_flags' => $recentFlags,
            'high_risk_users' => $highRiskUsers,
        ]);
    }

    /**
     * List all suspicious users
     */
    public function suspiciousUsers(Request $request): View
    {
        $query = UserTrustScore::with('user', 'user.fraudFlags')
            ->whereIn('status', ['suspicious', 'high_risk']);

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search by email or name
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('email', 'like', "%{$search}%")
                  ->orWhere('name', 'like', "%{$search}%");
            });
        }

        // Sort
        $sortBy = $request->input('sort_by', 'score');
        $sortDir = $request->input('sort_dir', 'asc');

        if ($sortBy === 'score') {
            $query->orderBy('score', $sortDir);
        } else {
            $query->latest('last_calculated_at');
        }

        $users = $query->paginate(20);

        return view('admin.fraud.suspicious-users', [
            'users' => $users,
            'status_filter' => $request->input('status', 'all'),
            'search' => $request->input('search', ''),
        ]);
    }

    /**
     * View detailed fraud analysis for a user
     */
    public function showUser(User $user): View
    {
        // Get or calculate trust score
        $trustScore = $user->userTrustScore ?? $this->trustCalculator->calculate($user);

        // Get all fraud flags
        $fraudFlags = FraudFlag::where('user_id', $user->id)
            ->orderByRaw("FIELD(status, 'active', 'resolved', 'false_positive')")
            ->get();

        // Get invite logs
        $inviteLogs = InviteLog::where('referrer_id', $user->id)
            ->latest()
            ->limit(50)
            ->get();

        // Get device fingerprints
        $devices = DeviceFingerprint::where('user_id', $user->id)->get();

        // Get related suspicious accounts
        $relatedUsers = $this->getRelatedSuspiciousAccounts($user);

        return view('admin.fraud.user-details', [
            'user' => $user,
            'trust_score' => $trustScore,
            'fraud_flags' => $fraudFlags,
            'invite_logs' => $inviteLogs,
            'devices' => $devices,
            'related_users' => $relatedUsers,
        ]);
    }

    /**
     * Recalculate trust score for a user
     */
    public function recalculateScore(User $user): RedirectResponse
    {
        try {
            $this->trustCalculator->calculate($user);

            return redirect()
                ->route('admin.fraud.show-user', $user)
                ->with('success', 'Trust score recalculated successfully');
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.fraud.show-user', $user)
                ->with('error', 'Error recalculating trust score: ' . $e->getMessage());
        }
    }

    /**
     * Resolve a fraud flag
     */
    public function resolveFlag(FraudFlag $flag): RedirectResponse
    {
        $flag->update([
            'status' => 'resolved',
            'resolved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Flag resolved');
    }

    /**
     * Mark a fraud flag as false positive
     */
    public function markFalsePositive(FraudFlag $flag): RedirectResponse
    {
        $flag->update([
            'status' => 'false_positive',
            'resolved_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Flag marked as false positive');
    }

    /**
     * Whitelist a user (mark as trusted)
     */
    public function whitelistUser(User $user): RedirectResponse
    {
        $trustScore = $user->userTrustScore;

        if ($trustScore) {
            $trustScore->update([
                'status' => 'trusted',
                'score' => 100,
            ]);
        }

        $user->update(['is_flagged' => false, 'fraud_status' => 'clean']);

        return redirect()
            ->route('admin.fraud.show-user', $user)
            ->with('success', 'User whitelisted');
    }

    /**
     * Block a user (mark as high risk)
     */
    public function blockUser(User $user): RedirectResponse
    {
        $trustScore = $user->userTrustScore;

        if ($trustScore) {
            $trustScore->update([
                'status' => 'high_risk',
                'score' => 0,
            ]);
        }

        $user->update(['is_flagged' => true, 'fraud_status' => 'blocked']);

        return redirect()
            ->route('admin.fraud.show-user', $user)
            ->with('success', 'User blocked');
    }

    /**
     * View fraud flag details
     */
    public function showFlag(FraudFlag $flag): View
    {
        return view('admin.fraud.flag-details', [
            'flag' => $flag,
            'user' => $flag->user,
        ]);
    }

    /**
     * List all fraud flags with filtering
     */
    public function fraudFlags(Request $request): View
    {
        $query = FraudFlag::with('user');

        // Filter by status
        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Filter by flag type
        if ($request->has('flag_type') && $request->flag_type !== 'all') {
            $query->where('flag_type', $request->flag_type);
        }

        // Filter by severity
        if ($request->has('severity') && $request->severity !== 'all') {
            $query->where('severity', $request->severity);
        }

        // Sort
        $sortBy = $request->input('sort_by', 'created_at');
        $sortDir = $request->input('sort_dir', 'desc');
        $query->orderBy($sortBy, $sortDir);

        $flags = $query->paginate(50);

        return view('admin.fraud.flags', [
            'flags' => $flags,
            'status_filter' => $request->input('status', 'all'),
            'flag_type_filter' => $request->input('flag_type', 'all'),
            'severity_filter' => $request->input('severity', 'all'),
        ]);
    }

    /**
     * View detailed device fingerprint analysis
     */
    public function deviceAnalysis(Request $request): View
    {
        $query = DeviceFingerprint::selectRaw('fingerprint_hash, COUNT(DISTINCT user_id) as account_count, is_suspicious')
            ->groupBy('fingerprint_hash');

        // Filter by suspicious
        if ($request->has('suspicious') && $request->suspicious === '1') {
            $query->where('is_suspicious', true);
        }

        // Filter by account count
        if ($request->has('min_accounts')) {
            $query->havingRaw('COUNT(DISTINCT user_id) >= ?', [$request->min_accounts]);
        }

        $devices = $query->orderByRaw('account_count DESC')
            ->paginate(20);

        return view('admin.fraud.device-analysis', [
            'devices' => $devices,
        ]);
    }

    /**
     * View detailed IP address analysis
     */
    public function ipAnalysis(Request $request): View
    {
        $query = User::selectRaw('ip_address, COUNT(*) as account_count')
            ->where('ip_address', '!=', null)
            ->groupBy('ip_address');

        // Filter by account count
        if ($request->has('min_accounts')) {
            $query->havingRaw('COUNT(*) >= ?', [$request->min_accounts]);
        } else {
            $query->havingRaw('COUNT(*) >= 5'); // Default: show clusters of 5+
        }

        $ips = $query->orderByRaw('account_count DESC')
            ->paginate(20);

        return view('admin.fraud.ip-analysis', [
            'ips' => $ips,
        ]);
    }

    /**
     * Recalculate all user trust scores
     */
    public function bulkRecalculate(Request $request): RedirectResponse
    {
        try {
            $count = $this->trustCalculator->bulkCalculate();

            return redirect()
                ->route('admin.fraud.index')
                ->with('success', "Successfully recalculated {$count} user trust scores");
        } catch (\Exception $e) {
            return redirect()
                ->route('admin.fraud.index')
                ->with('error', 'Error during bulk recalculation: ' . $e->getMessage());
        }
    }

    /**
     * Get related suspicious accounts (same IP, device, etc.)
     */
    private function getRelatedSuspiciousAccounts(User $user): array
    {
        $related = [
            'same_ip' => [],
            'same_device' => [],
            'circular_referrals' => [],
        ];

        // Same IP
        if ($user->ip_address) {
            $related['same_ip'] = User::where('ip_address', $user->ip_address)
                ->where('id', '!=', $user->id)
                ->with('userTrustScore')
                ->get()
                ->toArray();
        }

        // Same device
        if ($user->device_fingerprint) {
            $related['same_device'] = User::where('device_fingerprint', $user->device_fingerprint)
                ->where('id', '!=', $user->id)
                ->with('userTrustScore')
                ->get()
                ->toArray();
        }

        // Get fraud flags related to circular referrals
        $circularFlags = FraudFlag::where('user_id', $user->id)
            ->where('flag_type', 'CIRCULAR_REFERRAL')
            ->where('status', 'active')
            ->first();

        if ($circularFlags && isset($circularFlags->metadata['other_user_ids'])) {
            $related['circular_referrals'] = User::whereIn('id', $circularFlags->metadata['other_user_ids'])
                ->with('userTrustScore')
                ->get()
                ->toArray();
        }

        return $related;
    }
}
