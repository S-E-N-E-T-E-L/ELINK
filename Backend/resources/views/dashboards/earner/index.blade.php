<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Earner Dashboard — {{ config('app.name', 'SENETEL') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/design-system.css', 'resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="{{ asset('css/design-system.css') }}">
        <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @endif

    <style>
        /* ─── CSS VARIABLES ─────────────────────────── */
        :root {
            --bg:         #060403;
            --bg2:        #0b0804;
            --surface:    #100d08;
            --card:       #161008;
            --amber:      #ff8c00;
            --coral:      #ff4d2e;
            --gold:       #ffc044;
            --gold-lt:    #ffe8a0;
            --emerald:    #00c97d;
            --rose:       #ff3f6c;
            --text:       #faf3e8;
            --muted:      #8a7a62;
            --dim:        #3d3020;
            --border:     rgba(255,160,40,0.1);
            --border-hi:  rgba(255,160,40,0.28);
            --glow-amber: rgba(255,140,0,0.22);
            --glow-coral: rgba(255,77,46,0.18);
            --grad-fire:  linear-gradient(135deg,#ff8c00 0%,#ff4d2e 55%,#ff1f7e 100%);
            --grad-gold:  linear-gradient(135deg,#ffc044 0%,#ff8c00 100%);
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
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
            z-index: 0;
            pointer-events: none;
            opacity: 0.025;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 512 512' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.75' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)'/%3E%3C/svg%3E");
        }

        body::after {
            content: '';
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            background: radial-gradient(ellipse 90% 90% at 50% 50%, transparent 40%, rgba(4,2,1,0.7) 100%);
        }

        /* ─── MAIN CONTAINER ────────────────────────── */
        .dashboard {
            position: relative;
            z-index: 2;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* ─── NAVBAR ────────────────────────────────── */
        nav {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
            backdrop-filter: blur(32px) saturate(1.6);
            -webkit-backdrop-filter: blur(32px);
            background: rgba(6,4,3,0.78);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 72px;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 14px;
            text-decoration: none;
        }

        .logo-mark {
            width: 42px;
            height: 42px;
            background: var(--grad-fire);
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: 'Fraunces', serif;
            font-weight: 900;
            font-size: 20px;
            color: #fff;
            letter-spacing: -0.02em;
            box-shadow: 0 0 28px var(--glow-amber), inset 0 1px 0 rgba(255,255,255,0.25);
            position: relative;
            overflow: hidden;
        }

        .logo-mark::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 50%;
            background: linear-gradient(180deg, rgba(255,255,255,0.18) 0%, transparent);
            border-radius: 14px 14px 0 0;
        }

        .logo-text {
            font-family: 'Fraunces', serif;
            font-weight: 700;
            font-size: 22px;
            color: var(--text);
            letter-spacing: 0.08em;
        }

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .user-name {
            font-size: 14px;
            font-weight: 500;
            color: var(--muted);
        }

        .logout-btn {
            padding: 10px 24px;
            background: rgba(255,140,0,0.06);
            border: 1px solid var(--border-hi);
            border-radius: 12px;
            color: var(--text);
            font-size: 14px;
            font-weight: 400;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
            backdrop-filter: blur(6px);
        }

        .logout-btn:hover {
            background: rgba(255,140,0,0.12);
            border-color: var(--amber);
            transform: translateY(-2px);
        }

        /* ─── CONTENT AREA ──────────────────────────── */
        .content {
            margin-top: 72px;
            width: 100%;
            padding: 80px 32px;
            max-width: 1200px;
            margin-left: auto;
            margin-right: auto;
            position: relative;
            z-index: 2;
        }

        /* ─── PAGE HEADER ───────────────────────────── */
        .page-header {
            margin-bottom: 60px;
        }

        .page-title {
            font-family: 'Fraunces', serif;
            font-size: clamp(36px, 5vw, 56px);
            font-weight: 900;
            letter-spacing: -0.03em;
            color: var(--text);
            margin-bottom: 16px;
            line-height: 1.1;
        }

        .page-subtitle {
            font-size: 17px;
            color: var(--muted);
            line-height: 1.8;
            font-weight: 300;
            max-width: 560px;
        }

        /* ─── GRID ──────────────────────────────────── */
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
            margin-bottom: 60px;
        }

        /* ─── CARD ──────────────────────────────────── */
        .card {
            background: var(--card);
            border: 1px solid var(--border-hi);
            border-radius: 24px;
            padding: 36px;
            transition: all 0.3s;
            position: relative;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05);
        }

        .card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,160,60,0.45), transparent);
        }

        .card:hover {
            border-color: var(--amber);
            transform: translateY(-6px);
            box-shadow: 0 40px 80px rgba(0,0,0,0.6), 0 0 60px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.04);
        }

        .card-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 20px;
        }

        .card-icon {
            width: 58px;
            height: 58px;
            background: rgba(255,140,0,0.1);
            border: 1px solid rgba(255,140,0,0.22);
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 0 20px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.06);
            transition: all 0.3s;
        }

        .card:hover .card-icon {
            background: rgba(255,140,0,0.18);
            box-shadow: 0 0 30px rgba(255,140,0,0.2), inset 0 1px 0 rgba(255,255,255,0.1);
        }

        .card-icon svg {
            width: 26px;
            height: 26px;
            color: var(--amber);
        }

        .card-title {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--muted);
        }

        .card-value {
            font-family: 'Fraunces', serif;
            font-size: 42px;
            font-weight: 700;
            color: var(--gold);
            margin-bottom: 12px;
            line-height: 1;
            text-shadow: 0 0 30px rgba(255,192,68,0.4);
        }

        .card-meta {
            font-size: 13px;
            color: var(--muted);
            font-weight: 300;
        }

        /* ─── EMPTY STATE ───────────────────────────── */
        .empty-state {
            text-align: center;
            padding: 60px 40px;
            background: var(--card);
            border: 1px solid var(--border-hi);
            border-radius: 24px;
            position: relative;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04);
        }

        .empty-state::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, rgba(255,160,60,0.45), transparent);
        }

        .empty-icon {
            width: 100px;
            height: 100px;
            background: rgba(255,140,0,0.1);
            border: 1px solid rgba(255,140,0,0.22);
            border-radius: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 30px;
            box-shadow: 0 0 20px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.06);
        }

        .empty-icon svg {
            width: 50px;
            height: 50px;
            color: var(--amber);
        }

        .empty-title {
            font-family: 'Fraunces', serif;
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 12px;
        }

        .empty-text {
            font-size: 15px;
            color: var(--muted);
            line-height: 1.75;
            font-weight: 300;
        }

        /* ─── RESPONSIVE ─────────────────────────────── */
        @media (max-width: 768px) {
            .content {
                padding: 40px 16px;
                margin-top: 72px;
            }

            .page-title {
                font-size: 32px;
            }

            .grid {
                grid-template-columns: 1fr;
            }

            .nav-right {
                gap: 8px;
            }

            .user-name {
                display: none;
            }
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
            <div class="nav-right">
                <span class="user-name">{{ $user->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- ══════════════════════════════════════
         DASHBOARD CONTENT
    ═══════════════════════════════════════ -->
    <div class="dashboard">
        <div class="content">

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Welcome, {{ $user->name }}!</h1>
                <p class="page-subtitle">Earn money by inviting people and completing tasks. Build your network and grow your rewards.</p>
            </div>

            <!-- Stats Grid -->
            <div class="grid">

                <!-- Current Balance Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="card-title">Current Balance</h3>
                    </div>
                    <div class="card-value">${{ number_format($stats['balance'], 2) }}</div>
                    <p class="card-meta">Ready to withdraw</p>
                </div>

                <!-- Total Earned Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10h1.5a3 3 0 110 6H15m-6-6h1.5a3 3 0 110 6H9m4-11a4 4 0 11-8 0 4 4 0 018 0zM9 13a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <h3 class="card-title">Total Earned</h3>
                    </div>
                    <div class="card-value">${{ number_format($stats['total_earned'], 2) }}</div>
                    <p class="card-meta">All time earnings</p>
                </div>

                <!-- Pending Earnings Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="card-title">Pending Approval</h3>
                    </div>
                    <div class="card-value">${{ number_format($stats['pending_earnings'], 2) }}</div>
                    <p class="card-meta">Awaiting verification</p>
                </div>

                <!-- Completed Tasks Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                        <h3 class="card-title">Tasks Completed</h3>
                    </div>
                    <div class="card-value">{{ $stats['completed_tasks'] }}</div>
                    <p class="card-meta">Verified & paid</p>
                </div>

                <!-- Active Submissions Card -->
                <div class="card">
                    <div class="card-header">
                        <div class="card-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m7 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="card-title">In Progress</h3>
                    </div>
                    <div class="card-value">{{ $stats['active_submissions'] }}</div>
                    <p class="card-meta">Pending review</p>
                </div>

            </div>

            <!-- Alerts -->
            @if ($errors->any())
                <div style="margin-bottom: 32px; padding: 20px 24px; background: var(--card); border: 1px solid rgba(255,63,108,0.3); border-radius: 20px; color: var(--rose); font-size: 14px; box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04); position: relative; overflow: hidden;">
                    @foreach ($errors->all() as $error)
                        <div style="margin-bottom: 8px; font-weight: 400;">{{ $error }}</div>
                    @endforeach
                </div>
            @endif

            @if (session()->has('success'))
                <div style="margin-bottom: 32px; padding: 20px 24px; background: var(--card); border: 1px solid rgba(0,201,125,0.3); border-radius: 20px; color: var(--emerald); font-size: 14px; box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04); position: relative; overflow: hidden; font-weight: 400;">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Available Tasks Section -->
            <div style="margin-top: 80px;">
                <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px;">
                    <h2 style="font-family: 'Fraunces', serif; font-size: 32px; font-weight: 900; letter-spacing: -0.03em; color: var(--text);">Available Tasks</h2>
                    <a href="{{ route('earner.tasks') }}" style="color: var(--amber); font-size: 14px; font-weight: 500; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.color = 'var(--gold)'; this.style.transform = 'translateX(4px)';" onmouseout="this.style.color = 'var(--amber)'; this.style.transform = 'translateX(0)';">View All →</a>
                </div>

                @if ($availableTasks->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
                            </svg>
                        </div>
                        <h3 class="empty-title">No Tasks Available</h3>
                        <p class="empty-text">Check back soon for new earning opportunities</p>
                    </div>
                @else
                    <div style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 20px;">
                        @foreach ($availableTasks as $task)
                            <a href="{{ route('earner.task-detail', $task->id) }}" style="text-decoration: none; color: inherit;">
                                <div style="background: var(--card); border: 1px solid var(--border-hi); border-radius: 20px; padding: 28px; transition: all 0.3s; cursor: pointer; position: relative; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05);" onmouseover="this.style.borderColor = 'var(--amber)'; this.style.transform = 'translateY(-6px)'; this.style.boxShadow = '0 40px 80px rgba(0,0,0,0.6), 0 0 60px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.04)';" onmouseout="this.style.borderColor = 'var(--border-hi)'; this.style.transform = 'translateY(0)'; this.style.boxShadow = '0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05)';">
                                    <h3 style="font-size: 17px; font-weight: 600; color: var(--text); margin-bottom: 10px; font-family: 'Outfit', sans-serif;">{{ $task->title }}</h3>
                                    <p style="font-size: 14px; color: var(--muted); margin-bottom: 16px; line-height: 1.6; font-weight: 300;">{{ Str::limit($task->description, 80) }}</p>
                                    <div style="display: flex; align-items: center; gap: 8px; margin-bottom: 16px;">
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(255,140,0,0.1); border: 1px solid rgba(255,140,0,0.22); border-radius: 10px; font-size: 11px; font-weight: 600; color: var(--amber); text-transform: capitalize; letter-spacing: 0.05em;">
                                            {{ str_replace('_', ' ', $task->type) }}
                                        </span>
                                        <span style="font-size: 12px; color: var(--dim); font-weight: 400;">{{ $task->getRemainingUsers() }} left</span>
                                    </div>
                                    <div style="display: flex; align-items: center; justify-content: space-between; padding-top: 16px; border-top: 1px solid var(--border);">
                                        <span style="font-size: 12px; color: var(--muted); font-weight: 400;">Per completion</span>
                                        <span style="font-family: 'Fraunces', serif; font-size: 22px; font-weight: 700; color: var(--gold); text-shadow: 0 0 20px rgba(255,192,68,0.4);">${{ number_format($task->amount_per_user, 2) }}</span>
                                    </div>
                                </div>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <!-- Recent Submissions -->
            @if (!$recentSubmissions->isEmpty())
                <div style="margin-top: 80px;">
                    <div style="display: flex; align-items: center; justify-content: space-between; margin-bottom: 32px;">
                        <h2 style="font-family: 'Fraunces', serif; font-size: 32px; font-weight: 900; letter-spacing: -0.03em; color: var(--text);">Recent Submissions</h2>
                        <a href="{{ route('earner.submissions') }}" style="color: var(--amber); font-size: 14px; font-weight: 500; text-decoration: none; transition: all 0.2s;" onmouseover="this.style.color = 'var(--gold)'; this.style.transform = 'translateX(4px)';" onmouseout="this.style.color = 'var(--amber)'; this.style.transform = 'translateX(0)';">View All →</a>
                    </div>

                    <div style="display: grid; gap: 16px;">
                        @foreach ($recentSubmissions as $submission)
                            <div style="display: flex; align-items: center; justify-content: space-between; background: var(--card); border: 1px solid var(--border-hi); border-radius: 20px; padding: 24px; transition: all 0.3s; position: relative; overflow: hidden; box-shadow: 0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05);" onmouseover="this.style.borderColor = 'var(--amber)'; this.style.transform = 'translateY(-4px)'; this.style.boxShadow = '0 40px 80px rgba(0,0,0,0.6), 0 0 60px rgba(255,140,0,0.1), inset 0 1px 0 rgba(255,255,255,0.04)';" onmouseout="this.style.borderColor = 'var(--border-hi)'; this.style.transform = 'translateY(0)'; this.style.boxShadow = '0 24px 60px rgba(0,0,0,0.5), inset 0 1px 0 rgba(255,255,255,0.04), 0 0 40px rgba(255,140,0,0.05)';">
                                <div>
                                    <p style="font-size: 15px; font-weight: 600; color: var(--text); margin-bottom: 6px; font-family: 'Outfit', sans-serif;">{{ $submission->task->title }}</p>
                                    <p style="font-size: 12px; color: var(--muted); font-weight: 300;">Submitted {{ $submission->submitted_at->diffForHumans() }}</p>
                                </div>
                                <div style="display: flex; align-items: center; gap: 16px;">
                                    @if ($submission->status === 'pending')
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(255,140,0,0.1); border: 1px solid rgba(255,140,0,0.22); border-radius: 10px; font-size: 11px; font-weight: 600; color: var(--amber); letter-spacing: 0.05em;">Pending</span>
                                    @elseif ($submission->status === 'verified')
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(255,140,0,0.15); border: 1px solid rgba(255,140,0,0.3); border-radius: 10px; font-size: 11px; font-weight: 600; color: var(--gold); letter-spacing: 0.05em;">Verified</span>
                                    @elseif ($submission->status === 'paid')
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(0,201,125,0.15); border: 1px solid rgba(0,201,125,0.3); border-radius: 10px; font-size: 11px; font-weight: 600; color: var(--emerald); letter-spacing: 0.05em;">Paid</span>
                                    @else
                                        <span style="display: inline-block; padding: 6px 14px; background: rgba(255,63,108,0.15); border: 1px solid rgba(255,63,108,0.3); border-radius: 10px; font-size: 11px; font-weight: 600; color: var(--rose); letter-spacing: 0.05em;">Rejected</span>
                                    @endif
                                    <span style="font-family: 'Fraunces', serif; font-size: 20px; font-weight: 700; color: var(--gold); text-shadow: 0 0 20px rgba(255,192,68,0.4); min-width: 80px; text-align: right;">${{ number_format($submission->amount_earned, 2) }}</span>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

        </div>
    </div>

</body>
</html>
