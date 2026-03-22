<x-guest-layout>
    <div class="auth-header">
        <h1 class="auth-title">Confirm Password</h1>
        <p class="auth-subtitle">This is a secure area. Please confirm your password to continue.</p>
    </div>

    <form method="POST" action="{{ route('password.confirm') }}">
        @csrf

        <!-- Password -->
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="••••••••" />
            @error('password')
                <span class="error-message">{{ $message }}</span>
            @enderror
        </div>

        <!-- Submit Button -->
        <button type="submit" class="btn btn-submit">Confirm Password →</button>
    </form>
</x-guest-layout>
