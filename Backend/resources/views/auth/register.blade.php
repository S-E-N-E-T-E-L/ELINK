<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Register — {{ config('app.name', 'SENETEL') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:400,500,600,700,800&family=dm-sans:300,400,500&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

        :root {
            --bg:       #04060f;
            --surface:  #0b0f1e;
            --card:     #0f1425;
            --border:   rgba(99,120,255,0.12);
            --border-hi:rgba(99,120,255,0.35);
            --accent:   #4f6cff;
            --accent2:  #7b93ff;
            --accent-g: linear-gradient(135deg, #4f6cff 0%, #a36eff 100%);
            --gold:     #f5c842;
            --text:     #e8ecff;
            --muted:    #7880a8;
            --dim:      #3a3f5c;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
            display: flex;
            flex-direction: column;
        }

        /* ─── NOISE OVERLAY ─────────────────────────── */
        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        /* ─── GLOW BLOBS ────────────────────────────── */
        .blob {
            position: fixed;
            border-radius: 50%;
            filter: blur(120px);
            pointer-events: none;
            z-index: 0;
            animation: drift 18s ease-in-out infinite;
        }
        .blob-1 { width: 600px; height: 600px; background: rgba(79,108,255,0.09); top: -200px; right: -100px; animation-delay: 0s; }
        .blob-2 { width: 400px; height: 400px; background: rgba(163,110,255,0.07); bottom: 10%; left: -150px; animation-delay: -6s; }
        .blob-3 { width: 300px; height: 300px; background: rgba(245,200,66,0.04); top: 50%; left: 40%; animation-delay: -12s; }

        @keyframes drift {
            0%, 100% { transform: translate(0,0) scale(1); }
            33%       { transform: translate(30px,-20px) scale(1.05); }
            66%       { transform: translate(-20px,15px) scale(0.97); }
        }

        /* ─── NAVBAR ────────────────────────────────── */
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            background: rgba(4,6,15,0.75);
            border-bottom: 1px solid var(--border);
        }
        .nav-inner {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
        }
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-mark {
            width: 38px; height: 38px;
            background: var(--accent-g);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 18px; color: #fff;
            box-shadow: 0 0 20px rgba(79,108,255,0.4);
        }
        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 20px;
            color: var(--text); letter-spacing: 0.06em;
        }
        .nav-link {
            padding: 8px 18px; border-radius: 8px;
            font-size: 14px; font-weight: 500;
            color: var(--muted); text-decoration: none;
            transition: color 0.2s, background 0.2s;
        }
        .nav-link:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .btn-primary-sm {
            padding: 9px 22px;
            background: var(--accent-g);
            color: #fff; border-radius: 10px;
            font-size: 14px; font-weight: 600;
            text-decoration: none;
            transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 20px rgba(79,108,255,0.3);
            display: inline-block;
        }
        .btn-primary-sm:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 4px 30px rgba(79,108,255,0.45); }

        /* ─── PAGE LAYOUT ───────────────────────────── */
        .page-wrap {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 60px 24px;
            position: relative;
            z-index: 1;
        }

        /* ─── AUTH CARD (uses feature-card style) ────── */
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 48px 44px;
            animation: fadeUp 0.6s ease both;
        }

        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        /* ─── AUTH HEADER ───────────────────────────── */
        .auth-top {
            text-align: center;
            margin-bottom: 36px;
        }
        .auth-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 5px 14px;
            background: rgba(79,108,255,0.1);
            border: 1px solid var(--border-hi);
            border-radius: 100px;
            font-size: 12px;
            font-weight: 600;
            color: var(--accent2);
            margin-bottom: 20px;
            letter-spacing: 0.06em;
            text-transform: uppercase;
        }
        .badge-dot {
            width: 6px; height: 6px;
            background: var(--accent);
            border-radius: 50%;
            animation: pulse 2s ease infinite;
        }
        @keyframes pulse {
            0%, 100% { opacity: 1; box-shadow: 0 0 0 0 rgba(79,108,255,0.5); }
            50%       { opacity: 0.8; box-shadow: 0 0 0 6px rgba(79,108,255,0); }
        }
        .auth-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px; font-weight: 800;
            letter-spacing: -0.025em;
            color: var(--text);
            margin-bottom: 10px;
        }
        .auth-title .gradient-word {
            background: var(--accent-g);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }
        .auth-sub {
            font-size: 15px; font-weight: 300;
            color: var(--muted); line-height: 1.6;
        }

        /* ─── DIVIDER ────────────────────────────────── */
        .auth-divider {
            height: 1px;
            background: var(--border);
            margin-bottom: 32px;
        }

        /* ─── FORM GRID ─────────────────────────────── */
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
        }

        /* ─── FORM GROUP ─────────────────────────────── */
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.06em;
            text-transform: uppercase;
            margin-bottom: 8px;
        }
        .form-group input {
            width: 100%;
            padding: 13px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-group input::placeholder { color: var(--dim); }
        .form-group input:focus {
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,108,255,0.12);
        }
        .form-group input.is-error { border-color: #f87171; }
        .error-message {
            display: block;
            font-size: 12px;
            color: #f87171;
            margin-top: 6px;
        }

        /* ─── REFERRAL HINT ──────────────────────────── */
        .field-hint {
            font-size: 12px;
            color: var(--dim);
            margin-top: 6px;
        }

        /* ─── SUBMIT BUTTON ──────────────────────────── */
        .btn-submit {
            width: 100%;
            padding: 15px;
            background: var(--accent-g);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 8px;
            transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 28px rgba(79,108,255,0.35);
            letter-spacing: 0.01em;
        }
        .btn-submit:hover { opacity: 0.9; transform: translateY(-2px); box-shadow: 0 8px 36px rgba(79,108,255,0.45); }
        .btn-submit:active { transform: translateY(0); }

        /* ─── ALERT ──────────────────────────────────── */
        .alert {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            padding: 14px 18px;
            border-radius: 12px;
            margin-bottom: 24px;
            font-size: 14px;
            line-height: 1.5;
        }
        .alert svg { width: 16px; height: 16px; flex-shrink: 0; margin-top: 2px; }
        .alert-error { background: rgba(248,113,113,0.08); border: 1px solid rgba(248,113,113,0.25); color: #f87171; }

        /* ─── FOOTER ─────────────────────────────────── */
        .auth-footer {
            text-align: center;
            margin-top: 28px;
            padding-top: 24px;
            border-top: 1px solid var(--border);
            font-size: 14px;
            color: var(--muted);
        }
        .auth-footer a {
            color: var(--accent2);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .auth-footer a:hover { color: var(--text); }

        /* ─── TRUST STRIP ────────────────────────────── */
        .trust-strip {
            display: flex;
            justify-content: center;
            gap: 24px;
            margin-top: 28px;
        }
        .trust-item {
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 12px;
            color: var(--dim);
        }
        .trust-item svg { width: 14px; height: 14px; color: var(--accent); }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 540px) {
            .auth-card { padding: 36px 24px; }
            .form-row  { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

    <div class="blob blob-1"></div>
    <div class="blob blob-2"></div>
    <div class="blob blob-3"></div>

    <!-- ══════════════════════════════════════
         NAVBAR
    ═══════════════════════════════════════ -->
    <nav>
        <div class="nav-inner">
            <a href="/" class="logo">
                <div class="logo-mark">S</div>
                <span class="logo-text">SENETEL</span>
            </a>
            <div style="display:flex;align-items:center;gap:8px;">
                <a href="{{ route('login') }}" class="nav-link">Sign In</a>
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════
         AUTH CARD
    ═══════════════════════════════════════ -->
    <div class="page-wrap">
        <div class="auth-card">

            <!-- Header -->
            <div class="auth-top">
                <div class="auth-badge">
                    <span class="badge-dot"></span>
                    Free to join
                </div>
                <h1 class="auth-title">Join <span class="gradient-word">SENETEL</span></h1>
                <p class="auth-sub">Create your account and start building authentic networks backed by real trust scoring.</p>
            </div>

            <div class="auth-divider"></div>

            <!-- Error Alert -->
            @if ($errors->has('error') || session('error'))
                <div class="alert alert-error">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/></svg>
                    <div>{{ $errors->first('error') ?? session('error') }}</div>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- Name + Email row -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Full Name</label>
                        <input
                            id="name" type="text" name="name"
                            value="{{ old('name') }}"
                            required autofocus autocomplete="name"
                            placeholder="John Doe"
                            class="{{ $errors->has('name') ? 'is-error' : '' }}"
                        />
                        @error('name')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="email">Email Address</label>
                        <input
                            id="email" type="email" name="email"
                            value="{{ old('email') }}"
                            required autocomplete="username"
                            placeholder="you@email.com"
                            class="{{ $errors->has('email') ? 'is-error' : '' }}"
                        />
                        @error('email')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Password + Confirm row -->
                <div class="form-row">
                    <div class="form-group">
                        <label for="password">Password</label>
                        <input
                            id="password" type="password" name="password"
                            required autocomplete="new-password"
                            placeholder="••••••••"
                            class="{{ $errors->has('password') ? 'is-error' : '' }}"
                        />
                        @error('password')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label for="password_confirmation">Confirm Password</label>
                        <input
                            id="password_confirmation" type="password"
                            name="password_confirmation"
                            required autocomplete="new-password"
                            placeholder="••••••••"
                            class="{{ $errors->has('password_confirmation') ? 'is-error' : '' }}"
                        />
                        @error('password_confirmation')
                            <span class="error-message">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <!-- Referral Code (optional) -->
                @if(request()->has('ref') || old('referral_code'))
                <div class="form-group">
                    <label for="referral_code">Referral Code</label>
                    <input
                        id="referral_code" type="text" name="referral_code"
                        value="{{ old('referral_code', request('ref')) }}"
                        placeholder="Enter code (optional)"
                    />
                    <span class="field-hint">Leave blank if you weren't referred by anyone.</span>
                </div>
                @endif

                <!-- User Type Selection -->
                <div class="form-group">
                    <label for="user_type">I am a</label>
                    <select
                        id="user_type" name="user_type"
                        required
                        class="{{ $errors->has('user_type') ? 'is-error' : '' }}"
                        style="width: 100%; padding: 13px 16px; background: var(--surface); border: 1px solid var(--border); border-radius: 10px; color: var(--text); font-family: 'DM Sans', sans-serif; font-size: 15px; outline: none; transition: border-color 0.2s, box-shadow 0.2s;"
                    >
                        <option value="">-- Select Your Type --</option>
                        <option value="earner" {{ old('user_type') === 'earner' ? 'selected' : '' }}>Earner (Earn money via referrals & tasks)</option>
                        <option value="business" {{ old('user_type') === 'business' ? 'selected' : '' }}>Business (Run an app or website)</option>
                    </select>
                    @error('user_type')
                        <span class="error-message">{{ $message }}</span>
                    @enderror
                    <span class="field-hint">Choose your role. This determines your dashboard.</span>
                </div>

                <button type="submit" class="btn-submit">Create Account →</button>
            </form>

            <!-- Footer -->
            <div class="auth-footer">
                Already have an account? <a href="{{ route('login') }}">Sign in</a>
            </div>

            <!-- Trust indicators -->
            <div class="trust-strip">
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    Secure
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/></svg>
                    Fraud Detection
                </div>
                <div class="trust-item">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                    Instant Setup
                </div>
            </div>

        </div>
    </div>

</body>
</html>