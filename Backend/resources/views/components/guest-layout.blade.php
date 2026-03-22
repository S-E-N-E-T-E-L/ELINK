<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SENETEL') }}</title>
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
            padding: 0 24px;
        }
        .nav-inner {
            max-width: 1160px;
            margin: 0 auto;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 68px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
        }
        .logo-mark {
            width: 38px;
            height: 38px;
            background: var(--accent-g);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800;
            font-size: 18px;
            color: #fff;
            box-shadow: 0 0 20px rgba(79,108,255,0.4);
        }
        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 700;
            font-size: 20px;
            color: var(--text);
            letter-spacing: 0.06em;
        }
        .nav-links {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .nav-link {
            padding: 8px 18px;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
            text-decoration: none;
            transition: color 0.2s, background 0.2s;
        }
        .nav-link:hover { color: var(--text); background: rgba(255,255,255,0.04); }
        .btn-primary {
            padding: 9px 22px;
            background: var(--accent-g);
            color: #fff;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: opacity 0.2s, transform 0.2s, box-shadow 0.2s;
            box-shadow: 0 0 20px rgba(79,108,255,0.3);
            display: inline-block;
        }
        .btn-primary:hover { opacity: 0.9; transform: translateY(-1px); box-shadow: 0 4px 30px rgba(79,108,255,0.45); }

        /* ─── MAIN CONTAINER ────────────────────────── */
        .auth-container {
            position: relative;
            z-index: 1;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            padding: 40px 24px;
        }
        .auth-header {
            text-align: center;
            margin-bottom: 40px;
        }
        .auth-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 20px;
            padding: 48px;
            width: 100%;
            max-width: 420px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }
        .auth-title {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 12px;
            color: var(--text);
        }
        .auth-subtitle {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 32px;
            line-height: 1.6;
        }

        /* ─── FORM STYLES ──────────────────────────── */
        .form-group {
            margin-bottom: 24px;
        }
        .form-group:last-child {
            margin-bottom: 0;
        }
        label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 8px;
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        input[type="url"],
        textarea,
        select {
            width: 100%;
            padding: 12px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-family: 'DM Sans', sans-serif;
            font-size: 14px;
            transition: border-color 0.2s, box-shadow 0.2s;
        }
        input:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: var(--accent);
            box-shadow: 0 0 0 3px rgba(79,108,255,0.1);
        }
        input::placeholder {
            color: var(--muted);
        }

        /* ─── BUTTONS ───────────────────────────────── */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            padding: 12px 24px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            border: none;
            text-decoration: none;
            transition: all 0.2s;
            font-family: 'DM Sans', sans-serif;
        }
        .btn-submit {
            width: 100%;
            background: var(--accent-g);
            color: #fff;
            box-shadow: 0 0 20px rgba(79,108,255,0.3);
            margin-top: 8px;
        }
        .btn-submit:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 4px 30px rgba(79,108,255,0.45);
        }
        .btn-secondary {
            background: transparent;
            color: var(--text);
            border: 1px solid var(--border-hi);
            width: 100%;
        }
        .btn-secondary:hover {
            background: rgba(99,120,255,0.06);
            border-color: var(--accent2);
        }

        /* ─── HELPERS ───────────────────────────────── */
        .form-footer {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            color: var(--muted);
            margin-top: 16px;
        }
        .form-footer a {
            color: var(--accent);
            text-decoration: none;
            font-weight: 600;
            transition: color 0.2s;
        }
        .form-footer a:hover {
            color: var(--accent2);
        }
        .error-message {
            color: #f87171;
            font-size: 13px;
            margin-top: 6px;
            display: block;
        }
        .success-message {
            background: rgba(74,222,128,0.1);
            border: 1px solid rgba(74,222,128,0.3);
            color: #4ade80;
            padding: 12px 16px;
            border-radius: 10px;
            font-size: 13px;
            margin-bottom: 24px;
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 10px;
            margin: 16px 0;
        }
        .checkbox-group input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
            accent-color: var(--accent);
        }
        .checkbox-group label {
            margin: 0;
            text-transform: none;
            font-weight: 400;
            font-size: 14px;
        }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 600px) {
            .auth-card {
                padding: 32px 24px;
            }
            .auth-title {
                font-size: 24px;
            }
            nav {
                padding: 0 16px;
            }
        }
    </style>
</head>
<body>

    <!-- Atmosphere -->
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
            <div class="nav-links">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="nav-link">Dashboard</a>
                        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                            @csrf
                            <button type="submit" class="nav-link" style="background:none;border:none;padding:8px 18px;cursor:pointer;">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="nav-link">Sign In</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-primary">Get Started →</a>
                        @endif
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════
         AUTH CONTAINER
    ═══════════════════════════════════════ -->
    <div class="auth-container">
        <div class="auth-card">
            {{ $slot }}
        </div>
    </div>

</body>
</html>
