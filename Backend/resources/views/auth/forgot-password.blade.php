<x-guest-layout>
    <div class="auth-header">
        <h1 class="auth-title">Reset Password</h1>
        <p class="auth-subtitle">Forgot your password? No problem. Just enter your email address and we'll send you a password reset link.</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="success-message">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="your@email.com" />
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-submit">Send Reset Link →</button>
    </form>

    <!-- Footer Link -->
    <div class="form-footer" style="justify-content: center; margin-top: 24px;">
        Remember your password? 
        <a href="{{ route('login') }}">Sign in</a>
    </div>
</x-guest-layout>
