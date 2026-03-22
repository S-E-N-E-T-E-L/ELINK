<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\RewardService;
use Illuminate\Http\Request;

class RewardController extends Controller
{
    public function __construct(private RewardService $rewardService) {}

    /**
     * Display the rewards dashboard
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $stats = $this->rewardService->getRewardStats($user);
        $history = $this->rewardService->getRewardHistory($user);

        return view('rewards.dashboard', compact('stats', 'history'));
    }

    /**
     * Display the wallet page
     */
    public function wallet(Request $request)
    {
        $user = $request->user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return redirect()->route('rewards.index');
        }

        $stats = $wallet->getStats();
        $history = $this->rewardService->getRewardHistory($user, 20);

        return view('rewards.wallet', compact('wallet', 'stats', 'history'));
    }

    /**
     * Claim rewards
     */
    public function claim(Request $request)
    {
        $request->validate([
            'points' => 'required|integer|min:1',
        ]);

        $user = $request->user();
        $wallet = $user->wallet;

        if (!$wallet) {
            return response()->json(['success' => false, 'message' => 'Wallet not found'], 404);
        }

        $points = (int) $request->input('points');

        // Check if points exceed available balance
        if ($points > $wallet->getAvailableBalance()) {
            return response()->json([
                'success' => false,
                'message' => 'Insufficient balance to claim this amount',
            ], 400);
        }

        // Check trust score
        $trustScore = $user->trustScore;
        if (!$trustScore || $trustScore->score < 40) {
            return response()->json([
                'success' => false,
                'message' => 'Your trust score is too low to claim rewards',
            ], 400);
        }

        // Attempt to claim
        if ($wallet->claimPoints($points)) {
            return response()->json([
                'success' => true,
                'message' => "Successfully claimed {$points} reward points!",
                'new_balance' => $wallet->getAvailableBalance(),
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Failed to claim rewards. Please try again.',
        ], 400);
    }
}
