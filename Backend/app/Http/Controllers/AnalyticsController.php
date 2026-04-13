<?php

namespace App\Http\Controllers;

use App\Services\TrustService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    protected TrustService $trustService;

    public function __construct(TrustService $trustService)
    {
        $this->trustService = $trustService;
    }

    /**
     * Display analytics dashboard
     */
    public function dashboard(Request $request): View
    {
        $user = $request->user();
        $analytics = $this->trustService->getAnalytics($user);

        return view('analytics.dashboard', [
            'analytics' => $analytics,
            'user' => $user,
        ]);
    }

    /**
     * Display referral network
     */
    public function network(Request $request): View
    {
        $user = $request->user();
        $referrals = $user->referrals()
            ->with('referred')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('analytics.network', [
            'referrals' => $referrals,
            'user' => $user,
        ]);
    }

    /**
     * Display trust score details
     */
    public function trustScore(Request $request): View
    {
        $user = $request->user();
        $trustScore = $user->trustScore;
        $analytics = $this->trustService->getAnalytics($user);

        return view('analytics.trust-score', [
            'trustScore' => $trustScore,
            'analytics' => $analytics,
            'user' => $user,
        ]);
    }
}
