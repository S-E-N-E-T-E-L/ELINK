<x-guest-layout>
    <div class="auth-header">
        <h1 class="auth-title">Verify Email</h1>
        <p class="auth-subtitle">Thanks for signing up! We've sent a verification link to your email. Please check your inbox and click the link to verify your account.</p>
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="success-message">
            A new verification link has been sent to your email address. Check your inbox!
        </div>
    @endif

    <form method="POST" action="{{ route('verification.send') }}" style="margin-bottom: 16px;">
        @csrf
        <button type="submit" class="btn btn-submit">Resend Verification Email →</button>
    </form>

    <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button type="submit" class="btn btn-secondary">Sign Out</button>
    </form>
</x-guest-layout>
