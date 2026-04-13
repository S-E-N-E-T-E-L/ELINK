<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Referral;
use Illuminate\Support\Facades\Auth;

class ReferralController extends Controller
{

    public function registerReferral($code)
    {
        $referrer = User::where('referral_code', $code)->first();

        if (!$referrer) {
            return redirect('/register')
                       ->with('error', 'Invalid referral code.');
        }

        session(['referrer_id' => $referrer->id]);
        return redirect('/register');
    }

    public function storeReferral($user)
    {
        if (session()->has('referrer_id')) {
            // Capture IP and User Agent for fraud detection
            $ipAddress = request()->ip();
            $userAgent = request()->userAgent();

            Referral::create([
                'referrer_id' => session('referrer_id'),
                'referred_id' => $user->id,
                'ip_address' => $ipAddress,
                'user_agent' => $userAgent,
                'is_suspicious' => false,
            ]);

            // Clear the referrer session after use to prevent fraud
            session()->forget('referrer_id');
        }
    }
}