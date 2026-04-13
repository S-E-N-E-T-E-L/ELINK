<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // Update last login time
        $user = Auth::user();
        $user->update(['last_login_at' => now()]);

        // Redirect based on user type/role
        if ($user->is_admin) {
            return redirect()->intended(route('admin.dashboard', absolute: false));
        }

        return $user->account_type === 'business' 
            ? redirect()->intended(route('business.dashboard', absolute: false))
            : redirect()->intended(route('earner.dashboard', absolute: false));
    }

    /**
     * Handle an incoming admin authentication request.
     */
    public function storeAdmin(LoginRequest $request): RedirectResponse
    {
        $request->session()->put('admin_login_attempt', true);
        
        $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        // Try to authenticate with provided credentials
        if (!Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            return redirect()->back()
                ->withErrors(['email' => trans('auth.failed')])
                ->with('admin_login_attempt', true);
        }

        $request->session()->regenerate();

        $user = Auth::user();
        
        // Verify user is actually admin
        if (!$user->is_admin) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
            
            return redirect()->route('login')
                ->withErrors(['email' => 'Invalid admin credentials. This account does not have admin privileges.'])
                ->with('admin_login_attempt', true);
        }

        // Update last login time
        $user->update(['last_login_at' => now()]);

        $request->session()->forget('admin_login_attempt');

        return redirect()->intended(route('admin.dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        // Clear admin login session flag
        session()->forget('admin_login_attempt');

        return redirect('/login');
    }
}
