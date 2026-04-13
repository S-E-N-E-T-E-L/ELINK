<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'SENETEL') }} - Dashboard</title>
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
        .container {
            max-width: 1160px;
            margin: 0 auto;
            padding: 0 24px;
            position: relative;
            z-index: 1;
        }
        main {
            padding: 60px 24px;
        }

        /* ─── DASHBOARD CARDS ───────────────────────── */
        .dashboard-header {
            margin-bottom: 48px;
        }
        .dashboard-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(28px, 4vw, 44px);
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 8px;
            color: var(--text);
        }
        .dashboard-subtitle {
            font-size: 16px;
            color: var(--muted);
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 24px;
            margin-bottom: 48px;
        }
        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 32px;
            transition: border-color 0.25s, transform 0.25s, box-shadow 0.25s;
        }
        .stat-card:hover {
            border-color: var(--border-hi);
            transform: translateY(-4px);
            box-shadow: 0 20px 60px rgba(0,0,0,0.4), 0 0 0 1px var(--border-hi);
        }
        .stat-label {
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
            margin-bottom: 12px;
        }
        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 48px;
            font-weight: 800;
            background: var(--accent-g);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            display: block;
        }
        .stat-desc {
            font-size: 14px;
            color: var(--muted);
            margin-top: 8px;
        }

        /* ─── SECTION BASE ───────────────────────────── */
        section { padding: 48px 0; position: relative; }
        .section-tag {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: var(--accent);
            margin-bottom: 14px;
        }
        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: clamp(24px, 3vw, 36px);
            font-weight: 800;
            letter-spacing: -0.025em;
            margin-bottom: 12px;
        }

        /* ─── TABLE STYLES ─────────────────────────── */
        table {
            width: 100%;
            border-collapse: collapse;
        }
        table thead {
            background: var(--surface);
            border-bottom: 1px solid var(--border);
        }
        table th {
            padding: 16px;
            text-align: left;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            letter-spacing: 0.05em;
            text-transform: uppercase;
        }
        table td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }
        table tbody tr:hover {
            background: rgba(79,108,255,0.04);
        }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 900px) {
            .stats-grid { grid-template-columns: 1fr; }
        }
        @media (max-width: 600px) {
            main { padding: 40px 16px; }
            .container { padding: 0 16px; }
            nav { padding: 0 16px; }
        }
    </style>
</head>
<body>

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
                @auth
                    <a href="{{ route('admin.dashboard') }}" class="nav-link">Admin</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="background:none;border:none;padding:8px 18px;cursor:pointer;">Logout</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════
         MAIN CONTENT
    ═══════════════════════════════════════ -->
    <main>
        <div class="container">
            @yield('content')
        </div>
    </main>

</body>
</html>
