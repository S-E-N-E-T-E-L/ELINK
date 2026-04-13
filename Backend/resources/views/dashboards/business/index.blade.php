<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Business Dashboard — {{ config('app.name', 'SENETEL') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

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
            --success:    #10b981;
            --danger:     #ef4444;
        }

        html { scroll-behavior: smooth; }

        body {
            font-family: 'Outfit', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            overflow-x: hidden;
        }

        body::before {
            content: '';
            position: fixed;
            inset: 0;
            background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='noise'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23noise)' opacity='0.04'/%3E%3C/svg%3E");
            pointer-events: none;
            z-index: 0;
        }

        .dashboard {
            position: relative;
            z-index: 1;
        }

        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(32px) saturate(1.6);
            -webkit-backdrop-filter: blur(32px);
            background: rgba(6,4,3,0.78);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            max-width: 1400px;
            margin: 0 auto;
            padding: 0 24px;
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

        .nav-right {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .nav-menu {
            display: flex;
            gap: 8px;
        }

        .nav-link {
            padding: 8px 16px;
            background: rgba(79,108,255,0.05);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .nav-link:hover {
            background: rgba(79,108,255,0.15);
            border-color: var(--accent);
        }

        .logout-btn {
            padding: 8px 16px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 8px;
            color: #ef4444;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            transition: all 0.2s;
        }

        .logout-btn:hover {
            background: rgba(239,68,68,0.2);
        }

        .content {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 24px;
        }

        .page-header {
            margin-bottom: 40px;
        }

        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
        }

        .page-subtitle {
            font-size: 15px;
            color: var(--muted);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 24px;
            margin-bottom: 40px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            transition: all 0.2s;
        }

        .stat-card:hover {
            border-color: var(--accent);
            box-shadow: 0 0 24px rgba(79,108,255,0.15);
        }

        .stat-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 16px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            background: rgba(79,108,255,0.15);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .stat-icon svg {
            width: 20px;
            height: 20px;
            color: var(--accent);
        }

        .stat-label {
            font-size: 12px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.06em;
            font-weight: 600;
        }

        .stat-value {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            color: var(--text);
            margin-bottom: 8px;
        }

        .stat-meta {
            font-size: 12px;
            color: var(--dim);
        }

        .action-buttons {
            display: flex;
            gap: 12px;
            margin-bottom: 40px;
        }

        .btn {
            padding: 12px 24px;
            border-radius: 12px;
            font-family: 'Syne', sans-serif;
            font-size: 14px;
            font-weight: 700;
            text-decoration: none;
            cursor: pointer;
            border: none;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary {
            background: var(--accent-g);
            color: #fff;
            box-shadow: 0 0 20px rgba(79,108,255,0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 30px rgba(79,108,255,0.4);
        }

        .btn-secondary {
            background: rgba(79,108,255,0.1);
            border: 1px solid var(--border);
            color: var(--accent2);
        }

        .btn-secondary:hover {
            background: rgba(79,108,255,0.2);
            border-color: var(--accent);
        }

        .section {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 40px;
        }

        .section-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-title svg {
            width: 20px;
            height: 20px;
            color: var(--accent);
        }

        .empty-state {
            text-align: center;
            padding: 40px 20px;
        }

        .empty-icon {
            width: 80px;
            height: 80px;
            background: rgba(79,108,255,0.1);
            border-radius: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
        }

        .empty-icon svg {
            width: 40px;
            height: 40px;
            color: var(--accent);
        }

        .empty-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }

        .empty-text {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 20px;
        }

        .task-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 16px;
            background: rgba(79,108,255,0.05);
            border-radius: 12px;
            margin-bottom: 12px;
            border-left: 3px solid var(--accent);
        }

        .task-info {
            flex: 1;
        }

        .task-title {
            font-weight: 600;
            color: var(--text);
            margin-bottom: 4px;
        }

        .task-meta {
            font-size: 12px;
            color: var(--muted);
        }

        .progress-bar {
            height: 8px;
            background: rgba(79,108,255,0.1);
            border-radius: 4px;
            overflow: hidden;
            margin: 8px 0;
        }

        .progress-fill {
            height: 100%;
            background: linear-gradient(90deg, #4f6cff 0%, #a36eff 100%);
            transition: width 0.3s ease;
        }

        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 20px;
            display: flex;
            align-items: flex-start;
            gap: 12px;
        }

        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: #10b981;
        }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.3);
            color: #ef4444;
        }

        @media (max-width: 768px) {
            .nav-menu { display: none; }
            .page-title { font-size: 24px; }
            .grid { grid-template-columns: 1fr; }
            .action-buttons { flex-direction: column; }
        }
    </style>
</head>
<body>

    <div class="dashboard">
        <!-- Navigation -->
        <nav>
            <div class="nav-inner">
                <a href="/" class="logo">
                    <div class="logo-mark">S</div>
                    <span class="logo-text">SENETEL</span>
                </a>
                <div class="nav-right">
                    <div class="nav-menu">
                        <a href="{{ route('business.dashboard') }}" class="nav-link">Dashboard</a>
                        <a href="{{ route('business.wallet') }}" class="nav-link">Wallet</a>
                        <a href="{{ route('business.tasks') }}" class="nav-link">My Tasks</a>
                    </div>
                    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="logout-btn">Logout</button>
                    </form>
                </div>
            </div>
        </nav>

        <!-- Content -->
        <div class="content">
            <!-- Success/Error Messages -->
            @if(session('success'))
            <div class="alert alert-success">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ session('success') }}</span>
            </div>
            @endif

            @if($errors->any())
            <div class="alert alert-error">
                <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 20px; height: 20px;">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4v2m0 5v.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span>{{ $errors->first() }}</span>
            </div>
            @endif

            <!-- Page Header -->
            <div class="page-header">
                <h1 class="page-title">Business Dashboard</h1>
                <p class="page-subtitle">Manage your tasks, track earnings, and grow your user base</p>
            </div>

            <!-- Statistics Grid -->
            <div class="grid">
                <!-- Available Balance Card -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Available Balance</div>
                            <div class="stat-value">${{ number_format($wallet->balance, 2) }}</div>
                        </div>
                        <div class="stat-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="stat-meta">Total funded: ${{ number_format($wallet->total_funded, 2) }}</p>
                </div>

                <!-- Active Tasks Card -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Active Tasks</div>
                            <div class="stat-value">{{ $activeTasks }}</div>
                        </div>
                        <div class="stat-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                    </div>
                    <p class="stat-meta">{{ $completedTasks }} completed</p>
                </div>

                <!-- Total Users Card -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Total Users</div>
                            <div class="stat-value">{{ $totalUsers }}</div>
                        </div>
                        <div class="stat-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.856-1.487M15 10h1.5a3 3 0 110 6H15m-6-6h1.5a3 3 0 110 6H9m4-11a4 4 0 11-8 0 4 4 0 018 0zM9 13a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="stat-meta">Completed submissions</p>
                </div>

                <!-- Total Budget Card -->
                <div class="stat-card">
                    <div class="stat-header">
                        <div>
                            <div class="stat-label">Total Budget</div>
                            <div class="stat-value">${{ number_format($totalBudget, 2) }}</div>
                        </div>
                        <div class="stat-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="stat-meta">Spent: ${{ number_format($totalSpent, 2) }}</p>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="action-buttons">
                <a href="{{ route('business.createTask') }}" class="btn btn-primary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                    </svg>
                    Post New Task
                </a>
                <a href="{{ route('business.wallet') }}" class="btn btn-secondary">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" style="width: 18px; height: 18px;">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h10m4 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                    </svg>
                    Add Funds
                </a>
            </div>

            <!-- Recent Tasks Section -->
            <div class="section">
                <h2 class="section-title">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    Recent Tasks
                </h2>

                @if($recentTasks->isEmpty())
                    <div class="empty-state">
                        <div class="empty-icon">
                            <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <h3 class="empty-title">No Tasks Yet</h3>
                        <p class="empty-text">Create your first task to start reaching users</p>
                        <a href="{{ route('business.createTask') }}" class="btn btn-primary">Create Task</a>
                    </div>
                @else
                    @foreach($recentTasks as $task)
                    <div class="task-item">
                        <div class="task-info">
                            <div class="task-title">{{ $task->title }}</div>
                            <div class="task-meta">
                                {{ $task->completed_users }}/{{ $task->target_users }} users • ${{ number_format($task->amount_per_user, 2) }} per user
                            </div>
                            <div class="progress-bar">
                                <div class="progress-fill" style="width: {{ $task->getCompletionPercentage() }}%"></div>
                            </div>
                            <div class="task-meta">{{ $task->getCompletionPercentage() }}% Complete</div>
                        </div>
                        <a href="#" class="btn btn-secondary" style="margin-left: 20px;">View</a>
                    </div>
                    @endforeach
                @endif
            </div>

        </div>
    </div>

</body>
</html>
