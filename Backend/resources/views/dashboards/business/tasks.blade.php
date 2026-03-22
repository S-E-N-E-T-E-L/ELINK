<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Tasks — {{ config('app.name', 'SENETEL') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,300;0,9..144,600;0,9..144,700;0,9..144,900;1,9..144,700&family=Outfit:wght@300;400;500;600&display=swap" rel="stylesheet" />

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        :root {
            --bg: #04060f; --surface: #0b0f1e; --card: #0f1425;
            --border: rgba(99,120,255,0.12); --accent: #4f6cff;
            --accent-g: linear-gradient(135deg, #4f6cff 0%, #a36eff 100%);
            --text: #e8ecff; --muted: #7880a8;
        }
        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
        }
        nav {
            position: sticky;
            top: 0;
            z-index: 100;
            backdrop-filter: blur(20px);
            background: rgba(4,6,15,0.75);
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
        .logo { display: flex; align-items: center; gap: 12px; text-decoration: none; }
        .logo-mark {
            width: 38px; height: 38px;
            background: var(--accent-g);
            border-radius: 10px;
            display: flex; align-items: center; justify-content: center;
            font-family: 'Syne', sans-serif;
            font-weight: 800; font-size: 18px; color: #fff;
        }
        .logo-text {
            font-family: 'Syne', sans-serif;
            font-weight: 700; font-size: 20px; color: var(--text);
        }
        .nav-right { display: flex; align-items: center; gap: 16px; }
        .nav-link {
            padding: 8px 16px;
            background: rgba(79,108,255,0.05);
            border: 1px solid var(--border);
            color: var(--text);
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
        }
        .logout-btn {
            padding: 8px 16px;
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 8px;
            color: #ef4444;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
        }
        .content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 40px 24px;
        }
        .page-title {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 8px;
        }
        .page-subtitle {
            font-size: 15px;
            color: var(--muted);
            margin-bottom: 30px;
        }
        .btn-create {
            display: inline-block;
            padding: 12px 24px;
            background: var(--accent-g);
            color: #fff;
            border: none;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            margin-bottom: 30px;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-create:hover {
            transform: translateY(-2px);
        }
        .task-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            margin-bottom: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
        }
        .task-info {
            flex: 1;
        }
        .task-title {
            font-family: 'Syne', sans-serif;
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }
        .task-meta {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 12px;
        }
        .progress-bar {
            height: 6px;
            background: rgba(79,108,255,0.1);
            border-radius: 3px;
            overflow: hidden;
        }
        .progress-fill {
            height: 100%;
            background: var(--accent-g);
        }
        .task-actions {
            display: flex;
            gap: 12px;
        }
        .btn-small {
            padding: 8px 16px;
            background: rgba(79,108,255,0.1);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            text-decoration: none;
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }
        .btn-small:hover {
            background: rgba(79,108,255,0.2);
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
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
            font-size: 20px;
            font-weight: 700;
            color: var(--text);
            margin-bottom: 8px;
        }
        .empty-text {
            font-size: 14px;
            color: var(--muted);
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

    <nav>
        <div class="nav-inner">
            <a href="/" class="logo">
                <div class="logo-mark">S</div>
                <span class="logo-text">SENETEL</span>
            </a>
            <div class="nav-right">
                <a href="{{ route('business.dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('business.wallet') }}" class="nav-link">Wallet</a>
                <a href="{{ route('business.tasks') }}" class="nav-link">My Tasks</a>
                <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="content">
        <h1 class="page-title">My Tasks</h1>
        <p class="page-subtitle">View and manage all your posted tasks</p>

        <a href="{{ route('business.createTask') }}" class="btn-create">+ Create New Task</a>

        @if($tasks->isEmpty())
            <div class="empty-state">
                <div class="empty-icon">
                    <svg fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                </div>
                <h2 class="empty-title">No Tasks Yet</h2>
                <p class="empty-text">You haven't posted any tasks. Create one to start reaching earners!</p>
                <a href="{{ route('business.createTask') }}" class="btn-create">Create Your First Task</a>
            </div>
        @else
            @foreach($tasks as $task)
            <div class="task-card">
                <div class="task-info">
                    <div class="task-title">{{ $task->title }}</div>
                    <div class="task-meta">
                        <strong>${{ number_format($task->amount_per_user, 2) }}</strong> per user • 
                        <strong>{{ $task->completed_users }}/{{ $task->target_users }}</strong> users •
                        Status: <span style="text-transform: capitalize; color: var(--accent);">{{ $task->status }}</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width: {{ $task->getCompletionPercentage() }}%"></div>
                    </div>
                    <div class="task-meta" style="margin-top: 8px;">
                        {{ $task->getCompletionPercentage() }}% Complete • Budget: ${{ number_format($task->total_budget, 2) }} • Spent: ${{ number_format($task->total_spent, 2) }}
                    </div>
                </div>
                <div class="task-actions">
                    <a href="#" class="btn-small">View</a>
                    @if($task->status === 'active')
                    <form method="POST" action="#" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-small" style="background: rgba(239,68,68,0.1); color: #ef4444;">Pause</button>
                    </form>
                    @elseif($task->status === 'paused')
                    <form method="POST" action="#" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn-small" style="background: rgba(16,185,129,0.1); color: #10b981;">Resume</button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach

            <!-- Pagination -->
            <div style="margin-top: 40px; display: flex; justify-content: center; gap: 10px;">
                {{ $tasks->links() }}
            </div>
        @endif
    </div>

</body>
</html>
