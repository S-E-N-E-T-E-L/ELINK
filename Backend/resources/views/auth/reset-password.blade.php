<x-guest-layout>
    <div class="auth-header">
        <h1 class="auth-title">Create New Password</h1>
        <p class="auth-subtitle">Enter your email and choose a new password to regain access to your account.</p>
    </div>

    <form method="POST" action="{{ route('password.store') }}">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <!-- Email Address -->
        <div class="form-group">
            <label for="email">Email Address</label>
            <input id="email" type="email" name="email" value="{{ old('email', $request->email) }}" required autofocus autocomplete="username" placeholder="your@email.com" />
            @error('email')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Password -->
        <div class="form-group">
            <label for="password">New Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="••••••••" />
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Confirm Password -->
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="••••••••" />
            @error('password_confirmation')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-submit">Reset Password →</button>
    </form>

    <!-- Footer Link -->
    <div class="form-footer" style="justify-content: center; margin-top: 24px;">
        Know your password? 
        <a href="{{ route('login') }}">Sign in</a>
    </div>
</x-guest-layout>
