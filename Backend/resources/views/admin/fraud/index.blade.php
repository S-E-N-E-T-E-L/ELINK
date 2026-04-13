<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Fraud Detection Dashboard - Admin</title>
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

        /* Header */
        .header {
            margin-bottom: 30px;
        }

        .header h1 {
            font-family: 'Syne', sans-serif;
            font-size: 32px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .header p {
            color: var(--muted);
            font-size: 14px;
        }

        /* Stats Grid */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
            display: flex;
            flex-direction: column;
            gap: 12px;
        }

        .stat-icon {
            width: 40px;
            height: 40px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .stat-icon.danger { background: rgba(239,68,68,0.2); }
        .stat-icon.warning { background: rgba(245,158,11,0.2); }
        .stat-icon.info { background: rgba(79,108,255,0.2); }

        .stat-label {
            font-size: 13px;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            font-weight: 600;
        }

        .stat-value {
            font-size: 28px;
            font-weight: 700;
            color: var(--text);
        }

        .stat-change {
            font-size: 12px;
            color: var(--muted);
        }

        /* Tabs */
        .tabs {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            border-bottom: 1px solid var(--border);
            padding-bottom: 16px;
        }

        .tab-link {
            padding: 8px 16px;
            background: none;
            border: none;
            color: var(--muted);
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            border-bottom: 2px solid transparent;
            transition: all 0.2s;
        }

        .tab-link.active {
            color: var(--accent);
            border-bottom-color: var(--accent);
        }

        .tab-link:hover {
            color: var(--text);
        }

        /* Table */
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
            font-size: 14px;
        }

        tbody tr:last-child td {
            border-bottom: none;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }

        /* Status Badge */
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

        .badge-normal {
            background: rgba(79,108,255,0.2);
            color: #bfdbfe;
        }

        .badge-trusted {
            background: rgba(16,185,129,0.2);
            color: #86efac;
        }

        /* Score Bar */
        .score-bar {
            height: 6px;
            background: rgba(0,0,0,0.3);
            border-radius: 3px;
            overflow: hidden;
            display: inline-block;
            width: 100px;
        }

        .score-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #ef4444 0%, #f59e0b 50%, #10b981 100%);
            border-radius: 3px;
        }

        /* Actions */
        .actions {
            display: flex;
            gap: 8px;
        }

        .btn {
            padding: 6px 12px;
            background: rgba(79,108,255,0.2);
            border: 1px solid rgba(79,108,255,0.3);
            color: var(--accent2);
            border-radius: 8px;
            cursor: pointer;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.2s;
        }

        .btn:hover {
            background: rgba(79,108,255,0.3);
            border-color: rgba(79,108,255,0.5);
        }

        .btn-danger {
            background: rgba(239,68,68,0.2);
            border-color: rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        .btn-danger:hover {
            background: rgba(239,68,68,0.3);
        }

        .btn-success {
            background: rgba(16,185,129,0.2);
            border-color: rgba(16,185,129,0.3);
            color: #86efac;
        }

        .btn-success:hover {
            background: rgba(16,185,129,0.3);
        }

        /* Pagination */
        .pagination {
            display: flex;
            gap: 8px;
            justify-content: center;
            margin-top: 20px;
        }

        .pagination a,
        .pagination span {
            padding: 8px 12px;
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            text-decoration: none;
            font-size: 14px;
            transition: all 0.2s;
        }

        .pagination a:hover {
            background: var(--surface);
        }

        .pagination .active span {
            background: var(--accent);
            border-color: var(--accent);
            color: white;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--muted);
        }

        .empty-state-icon {
            font-size: 48px;
            margin-bottom: 16px;
        }

        .empty-state h3 {
            font-size: 18px;
            margin-bottom: 8px;
            color: var(--text);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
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
        <!-- Header -->
        <div class="header">
            <h1>🛡️ Fraud Detection System</h1>
            <p>Monitor and manage suspicious user accounts and referral fraud patterns</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon danger">👥</div>
                <div class="stat-label">Total Users</div>
                <div class="stat-value">{{ $stats['total_users'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon danger">🚨</div>
                <div class="stat-label">High Risk Users</div>
                <div class="stat-value" style="color: #fca5a5;">{{ $stats['high_risk_users'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon warning">⚠️</div>
                <div class="stat-label">Suspicious Users</div>
                <div class="stat-value" style="color: #fcd34d;">{{ $stats['suspicious_users'] }}</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon info">🚩</div>
                <div class="stat-label">Active Fraud Flags</div>
                <div class="stat-value">{{ $stats['active_fraud_flags'] }}</div>
            </div>
        </div>

        <!-- Recent Flags -->
        <div style="margin-bottom: 30px;">
            <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 16px;">🚩 Recent Fraud Flags</h2>

            @if($recent_flags->count() > 0)
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Flag Type</th>
                                <th>Severity</th>
                                <th>Status</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($recent_flags as $flag)
                                <tr>
                                    <td>
                                        <strong>{{ $flag->user->email }}</strong><br>
                                        <small style="color: var(--muted);">ID: {{ $flag->user->id }}</small>
                                    </td>
                                    <td>{{ str_replace('_', ' ', $flag->flag_type) }}</td>
                                    <td>
                                        @if($flag->severity === 'critical')
                                            <span class="badge badge-high-risk">CRITICAL</span>
                                        @elseif($flag->severity === 'high')
                                            <span class="badge badge-high-risk">HIGH</span>
                                        @elseif($flag->severity === 'medium')
                                            <span class="badge badge-suspicious">MEDIUM</span>
                                        @else
                                            <span class="badge badge-normal">LOW</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($flag->status === 'active')
                                            <span class="badge badge-high-risk">ACTIVE</span>
                                        @else
                                            <span class="badge badge-normal">{{ ucfirst($flag->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $flag->created_at->format('M d, Y H:i') }}</td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.fraud.show-user', $flag->user->id) }}" class="btn">View</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-container">
                    <div class="empty-state">
                        <div class="empty-state-icon">✨</div>
                        <h3>No Recent Flags</h3>
                        <p>No suspicious activity detected in the last period</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- High Risk Users -->
        <div style="margin-bottom: 30px;">
            <h2 style="font-size: 20px; font-weight: 700; margin-bottom: 16px;">📊 High Risk Users</h2>

            @if($high_risk_users->count() > 0)
                <div class="table-container">
                    <table>
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Trust Score</th>
                                <th>Email</th>
                                <th>Account Age</th>
                                <th>Risk Flags</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($high_risk_users as $ts)
                                <tr>
                                    <td>
                                        <strong>{{ $ts->user->name }}</strong><br>
                                        <small style="color: var(--muted);">ID: {{ $ts->user->id }}</small>
                                    </td>
                                    <td>
                                        <div style="display: flex; align-items: center; gap: 8px;">
                                            <div class="score-bar" style="width: 60px;">
                                                <div class="score-bar-fill" style="width: {{ $ts->score }}%;"></div>
                                            </div>
                                            <span style="font-weight: 700;">{{ $ts->score }}</span>
                                        </div>
                                    </td>
                                    <td>{{ $ts->user->email }}</td>
                                    <td>
                                        {{ $ts->user->created_at->diffForHumans() }}
                                    </td>
                                    <td>
                                        @if(count($ts->risk_flags) > 0)
                                            <small style="color: var(--muted);">{{ count($ts->risk_flags) }} flag(s)</small>
                                        @else
                                            <small style="color: var(--muted);">-</small>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="actions">
                                            <a href="{{ route('admin.fraud.show-user', $ts->user->id) }}" class="btn">Inspect</a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="table-container">
                    <div class="empty-state">
                        <div class="empty-state-icon">✅</div>
                        <h3>No High Risk Users</h3>
                        <p>All users have acceptable trust scores</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- View All Links -->
        <div style="display: flex; gap: 12px; justify-content: center; padding-bottom: 20px;">
            <a href="{{ route('admin.fraud.suspicious-users') }}" class="btn" style="background: rgba(79,108,255,0.2); border-color: rgba(79,108,255,0.3); color: var(--accent2);">
                View All Suspicious Users
            </a>
            <a href="{{ route('admin.fraud.fraudFlags') }}" class="btn" style="background: rgba(239,68,68,0.2); border-color: rgba(239,68,68,0.3); color: #fca5a5;">
                View All Fraud Flags
            </a>
        </div>
    </div>
</body>
</html>
