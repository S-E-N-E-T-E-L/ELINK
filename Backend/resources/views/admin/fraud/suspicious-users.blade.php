<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Suspicious Users - Admin</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=syne:400,500,600,700,800&family=dm-sans:300,400,500&display=swap" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }

        :root {
            --bg: #04060f;
            --surface: #0b0f1e;
            --card: #0f1425;
            --border: rgba(99,120,255,0.12);
            --accent: #4f6cff;
            --accent2: #7b93ff;
            --danger: #ef4444;
            --warning: #f59e0b;
            --success: #10b981;
            --text: #e8ecff;
            --muted: #7880a8;
        }

        body {
            font-family: 'DM Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            padding: 20px;
        }

        .container { max-width: 1200px; margin: 0 auto; }

        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .controls {
            display: flex;
            gap: 12px;
            margin-bottom: 20px;
            flex-wrap: wrap;
        }

        .search-box {
            flex: 1;
            min-width: 250px;
        }

        .search-box input {
            width: 100%;
            padding: 12px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 14px;
            outline: none;
        }

        .search-box input::placeholder { color: var(--muted); }

        .filter-select {
            padding: 12px 16px;
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--text);
            font-size: 14px;
            cursor: pointer;
        }

        .btn {
            padding: 12px 20px;
            background: rgba(79,108,255,0.2);
            border: 1px solid rgba(79,108,255,0.3);
            color: var(--accent2);
            border-radius: 10px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.2s;
            white-space: nowrap;
        }

        .btn:hover {
            background: rgba(79,108,255,0.3);
        }

        .table-container {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            overflow: hidden;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead {
            background: rgba(255,255,255,0.02);
            border-bottom: 1px solid var(--border);
        }

        th {
            padding: 16px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        td {
            padding: 16px;
            border-bottom: 1px solid var(--border);
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }

        .badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 6px;
            font-size: 12px;
            font-weight: 600;
        }

        .badge-high-risk {
            background: rgba(239,68,68,0.2);
            color: #fca5a5;
        }

        .badge-suspicious {
            background: rgba(245,158,11,0.2);
            color: #fcd34d;
        }

        .score-bar {
            height: 6px;
            background: rgba(0,0,0,0.3);
            border-radius: 3px;
            width: 100px;
            overflow: hidden;
            display: inline-block;
        }

        .score-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #ef4444 0%, #f59e0b 50%, #10b981 100%);
        }

        .actions {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 6px 12px;
            background: rgba(79,108,255,0.2);
            border: 1px solid rgba(79,108,255,0.3);
            color: var(--accent2);
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s;
        }

        .action-btn:hover {
            background: rgba(79,108,255,0.3);
        }

        .action-btn-danger {
            background: rgba(239,68,68,0.2);
            border-color: rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        .action-btn-danger:hover {
            background: rgba(239,68,68,0.3);
        }

        .action-btn-success {
            background: rgba(16,185,129,0.2);
            border-color: rgba(16,185,129,0.3);
            color: #86efac;
        }

        .action-btn-success:hover {
            background: rgba(16,185,129,0.3);
        }

        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a, .pagination span {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            transition: all 0.2s;
        }

        .pagination .active span {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }

        @media (max-width: 768px) {
            .controls {
                flex-direction: column;
            }

            .search-box {
                min-width: auto;
            }

            table {
                font-size: 12px;
            }

            th, td {
                padding: 12px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>⚠️ Suspicious Users</h1>
            <p style="color: var(--muted); font-size: 14px; margin-top: 5px;">
                Users with low trust scores or fraud indicators
            </p>
        </div>

        <!-- Filters -->
        <div class="controls">
            <form method="GET" style="display: flex; gap: 12px; flex: 1; flex-wrap: wrap;">
                <div class="search-box">
                    <input type="text" name="search" placeholder="Search by email or name..." value="{{ request('search') }}">
                </div>

                <select name="status" class="filter-select" onchange="this.form.submit();">
                    <option value="all">All Statuses</option>
                    <option value="suspicious" {{ request('status') === 'suspicious' ? 'selected' : '' }}>Suspicious</option>
                    <option value="high_risk" {{ request('status') === 'high_risk' ? 'selected' : '' }}>High Risk</option>
                </select>

                <select name="sort_by" class="filter-select" onchange="this.form.submit();">
                    <option value="score" {{ request('sort_by') === 'score' ? 'selected' : '' }}>Sort by Score</option>
                    <option value="recent" {{ request('sort_by') === 'recent' ? 'selected' : '' }}>Most Recent</option>
                </select>

                <button type="submit" class="btn">Search</button>
            </form>
        </div>

        <!-- Users Table -->
        @if($users->count() > 0)
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>User</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Trust Score</th>
                            <th>Flags</th>
                            <th>Account Age</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($users as $ts)
                            <tr>
                                <td>
                                    <strong>{{ $ts->user->name }}</strong><br>
                                    <small style="color: var(--muted);">ID: {{ $ts->user->id }}</small>
                                </td>
                                <td>{{ $ts->user->email }}</td>
                                <td>
                                    @if($ts->status === 'high_risk')
                                        <span class="badge badge-high-risk">HIGH RISK</span>
                                    @else
                                        <span class="badge badge-suspicious">SUSPICIOUS</span>
                                    @endif
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 8px;">
                                        <div class="score-bar">
                                            <div class="score-bar-fill" style="width: {{ $ts->score }}%;"></div>
                                        </div>
                                        <span style="font-weight: 700; min-width: 30px;">{{ $ts->score }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if(count($ts->risk_flags) > 0)
                                        <small style="color: var(--muted);">{{ count($ts->risk_flags) }} flag(s)</small>
                                    @else
                                        <small style="color: var(--muted);">-</small>
                                    @endif
                                </td>
                                <td>{{ $ts->user->created_at->diffForHumans() }}</td>
                                <td>
                                    <div class="actions">
                                        <a href="{{ route('admin.fraud.show-user', $ts->user->id) }}" class="action-btn">
                                            View Details
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            {{ $users->links('pagination::bootstrap-4') }}
        @else
            <div class="table-container" style="text-align: center; padding: 40px;">
                <div style="font-size: 48px; margin-bottom: 16px;">✨</div>
                <h3 style="color: var(--text); font-size: 18px; margin-bottom: 8px;">No Suspicious Users</h3>
                <p style="color: var(--muted); font-size: 14px;">All users have acceptable trust scores</p>
            </div>
        @endif

        <!-- Back Button -->
        <div style="margin-top: 20px; text-align: center;">
            <a href="{{ route('admin.fraud.index') }}" class="btn">← Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
