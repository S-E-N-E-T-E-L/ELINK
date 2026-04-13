<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Fraud Analysis - {{ $user->email }}</title>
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
            display: flex;
            align-items: center;
            justify-content: space-between;
            margin-bottom: 30px;
            gap: 20px;
        }

        .header-left h1 {
            font-family: 'Syne', sans-serif;
            font-size: 28px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .header-left p {
            color: var(--muted);
            font-size: 14px;
        }

        .header-actions {
            display: flex;
            gap: 12px;
        }

        .btn {
            padding: 12px 20px;
            border-radius: 10px;
            border: none;
            cursor: pointer;
            font-weight: 600;
            font-size: 14px;
            transition: all 0.2s;
        }

        .btn-primary {
            background: rgba(79,108,255,0.2);
            border: 1px solid rgba(79,108,255,0.3);
            color: var(--accent2);
        }

        .btn-primary:hover {
            background: rgba(79,108,255,0.3);
        }

        .btn-success {
            background: rgba(16,185,129,0.2);
            border: 1px solid rgba(16,185,129,0.3);
            color: #86efac;
        }

        .btn-success:hover {
            background: rgba(16,185,129,0.3);
        }

        .btn-danger {
            background: rgba(239,68,68,0.2);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        .btn-danger:hover {
            background: rgba(239,68,68,0.3);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .card {
            background: var(--card);
            border: 1px solid var(--border);
            border-radius: 16px;
            padding: 24px;
        }

        .card h2 {
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-row {
            display: flex;
            justify-content: space-between;
            padding: 12px 0;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .info-row:last-child {
            border-bottom: none;
        }

        .info-label {
            color: var(--muted);
            font-size: 13px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .info-value {
            color: var(--text);
            font-weight: 600;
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

        .badge-normal {
            background: rgba(79,108,255,0.2);
            color: #bfdbfe;
        }

        .badge-trusted {
            background: rgba(16,185,129,0.2);
            color: #86efac;
        }

        .score-meter {
            margin: 20px 0;
        }

        .score-bar {
            height: 12px;
            background: rgba(0,0,0,0.3);
            border-radius: 6px;
            overflow: hidden;
            margin-bottom: 8px;
        }

        .score-bar-fill {
            height: 100%;
            background: linear-gradient(90deg, #ef4444 0%, #f59e0b 50%, #10b981 100%);
            border-radius: 6px;
        }

        .score-labels {
            display: flex;
            justify-content: space-between;
            font-size: 12px;
            color: var(--muted);
        }

        .section {
            margin-bottom: 30px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            padding: 12px;
            text-align: left;
            font-size: 12px;
            font-weight: 600;
            color: var(--muted);
            text-transform: uppercase;
            letter-spacing: 0.05em;
            border-bottom: 1px solid var(--border);
            background: rgba(255,255,255,0.02);
        }

        td {
            padding: 12px;
            border-bottom: 1px solid var(--border);
            font-size: 14px;
        }

        tbody tr:hover {
            background: rgba(255,255,255,0.02);
        }

        .empty-state {
            text-align: center;
            padding: 40px;
            color: var(--muted);
        }

        .alert {
            padding: 16px;
            border-radius: 10px;
            margin-bottom: 20px;
            display: flex;
            gap: 12px;
            align-items: flex-start;
        }

        .alert-success {
            background: rgba(16,185,129,0.1);
            border: 1px solid rgba(16,185,129,0.3);
            color: #86efac;
        }

        .alert-error {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.3);
            color: #fca5a5;
        }

        @media (max-width: 768px) {
            .header {
                flex-direction: column;
                align-items: flex-start;
            }

            .header-actions {
                width: 100%;
                flex-wrap: wrap;
            }

            .grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="header-left">
                <h1>🔍 Fraud Analysis: {{ $user->name }}</h1>
                <p>{{ $user->email }} • User ID: {{ $user->id }}</p>
            </div>
            <div class="header-actions">
                <form method="POST" action="{{ route('admin.fraud.recalculate-score', $user->id) }}" style="display: inline;">
                    @csrf
                    <button type="submit" class="btn btn-primary">🔄 Recalculate Score</button>
                </form>

                @if($user->fraud_status !== 'clean')
                    <form method="POST" action="{{ route('admin.fraud.whitelist-user', $user->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-success" onclick="return confirm('Whitelist this user?')">✅ Whitelist</button>
                    </form>
                @endif

                @if(!$user->is_suspended)
                    <form method="POST" action="{{ route('admin.fraud.block-user', $user->id) }}" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-danger" onclick="return confirm('Block this user?')">🚫 Block</button>
                    </form>
                @endif

                <a href="{{ route('admin.fraud.suspicious-users') }}" class="btn btn-primary">← Back</a>
            </div>
        </div>

        <!-- Alerts -->
        @if(session('success'))
            <div class="alert alert-success">
                <span>✓</span>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-error">
                <span>✕</span>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <!-- Main Grid -->
        <div class="grid">
            <!-- Trust Score Card -->
            <div class="card">
                <h2>📊 Trust Score</h2>

                <div style="text-align: center; padding: 20px 0;">
                    <div style="font-size: 48px; font-weight: 800; color: var(--accent);">{{ $trust_score->score }}</div>
                    <div style="color: var(--muted); margin-top: 8px;">out of 100</div>

                    <div style="margin-top: 20px;">
                        @if($trust_score->status === 'trusted')
                            <span class="badge badge-trusted">✓ TRUSTED</span>
                        @elseif($trust_score->status === 'normal')
                            <span class="badge badge-normal">◆ NORMAL</span>
                        @elseif($trust_score->status === 'suspicious')
                            <span class="badge badge-suspicious">⚠ SUSPICIOUS</span>
                        @else
                            <span class="badge badge-high-risk">🚨 HIGH RISK</span>
                        @endif
                    </div>
                </div>

                <div class="score-meter">
                    <div class="score-bar">
                        <div class="score-bar-fill" style="width: {{ $trust_score->score }}%;"></div>
                    </div>
                    <div class="score-labels">
                        <span>0</span>
                        <span>30</span>
                        <span>50</span>
                        <span>80</span>
                        <span>100</span>
                    </div>
                </div>

                <div style="text-align: center; font-size: 12px; color: var(--muted); margin-top: 12px;">
                    Last calculated: {{ $trust_score->last_calculated_at->diffForHumans() }}
                </div>
            </div>

            <!-- User Info Card -->
            <div class="card">
                <h2>👤 Account Information</h2>

                <div class="info-row">
                    <span class="info-label">Account Type</span>
                    <span class="info-value">{{ ucfirst($user->account_type ?? $user->user_type) }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Status</span>
                    <span class="info-value">
                        @if($user->is_suspended)
                            <span class="badge badge-high-risk">SUSPENDED</span>
                        @elseif($user->fraud_status === 'blocked')
                            <span class="badge badge-high-risk">BLOCKED</span>
                        @else
                            <span class="badge badge-normal">ACTIVE</span>
                        @endif
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Fraud Status</span>
                    <span class="info-value">{{ ucfirst(str_replace('_', ' ', $user->fraud_status ?? 'unknown')) }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Created</span>
                    <span class="info-value">{{ $user->created_at->format('M d, Y H:i') }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Last Login</span>
                    <span class="info-value">
                        @if($user->last_login_at)
                            {{ $user->last_login_at->diffForHumans() }}
                        @else
                            Never
                        @endif
                    </span>
                </div>

                <div class="info-row">
                    <span class="info-label">Account Age</span>
                    <span class="info-value">{{ $user->created_at->diffInDays(now()) }} days</span>
                </div>
            </div>

            <!-- Activity Card -->
            <div class="card">
                <h2>🎯 Activity Metrics</h2>

                <div class="info-row">
                    <span class="info-label">Invites Sent</span>
                    <span class="info-value">{{ $user->invite_count ?? 0 }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Activity Score</span>
                    <span class="info-value">{{ $user->activity_score ?? 0 }}/100</span>
                </div>

                <div class="info-row">
                    <span class="info-label">IP Address</span>
                    <span class="info-value" style="font-family: monospace; font-size: 12px;">{{ $user->ip_address ?? 'N/A' }}</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Device FP</span>
                    <span class="info-value" style="font-family: monospace; font-size: 12px;">{{ substr($user->device_fingerprint ?? 'N/A', 0, 16) }}...</span>
                </div>

                <div class="info-row">
                    <span class="info-label">Referrer</span>
                    <span class="info-value">
                        @if($user->referrer)
                            <a href="{{ route('admin.fraud.show-user', $user->referrer->id) }}" style="color: var(--accent); text-decoration: none;">
                                {{ $user->referrer->email }}
                            </a>
                        @else
                            -
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Fraud Flags Section -->
        <div class="section">
            <div class="section-title">🚩 Active Fraud Flags</div>

            @if($fraud_flags->where('status', 'active')->count() > 0)
                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Flag Type</th>
                                <th>Severity</th>
                                <th>Description</th>
                                <th>Created</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($fraud_flags->where('status', 'active') as $flag)
                                <tr>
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
                                    <td>{{ $flag->description }}</td>
                                    <td>{{ $flag->created_at->format('M d, Y') }}</td>
                                    <td>
                                        <form method="POST" action="{{ route('admin.fraud.resolve-flag', $flag->id) }}" style="display: inline;">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 12px;">Resolve</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="card">
                    <div class="empty-state">
                        <div style="font-size: 32px; margin-bottom: 12px;">✨</div>
                        <p>No active fraud flags</p>
                    </div>
                </div>
            @endif
        </div>

        <!-- Invite Logs Section -->
        @if($invite_logs->count() > 0)
            <div class="section">
                <div class="section-title">📨 Recent Invite Activity</div>

                <div class="card">
                    <table>
                        <thead>
                            <tr>
                                <th>Invited User</th>
                                <th>Status</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($invite_logs->take(10) as $log)
                                <tr>
                                    <td>
                                        @if($log->invitedUser)
                                            <a href="{{ route('admin.fraud.show-user', $log->invitedUser->id) }}" style="color: var(--accent); text-decoration: none;">
                                                {{ $log->invitedUser->email }}
                                            </a>
                                        @else
                                            {{ $log->invited_email ?? 'Unknown' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($log->status === 'completed')
                                            <span class="badge badge-trusted">✓ Completed</span>
                                        @else
                                            <span class="badge badge-normal">⧖ {{ ucfirst($log->status) }}</span>
                                        @endif
                                    </td>
                                    <td>{{ $log->created_at->format('M d, Y H:i') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        @endif

        <!-- Related Suspicious Accounts -->
        <div class="section">
            <div class="section-title">🔗 Related Accounts</div>

            <div class="grid">
                <!-- Same IP -->
                @if(!empty($related_users['same_ip']))
                    <div class="card">
                        <h2 style="margin-bottom: 12px;">📍 Same IP Address</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Trust Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($related_users['same_ip'], 0, 5) as $related)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.fraud.show-user', $related['id'] ?? 0) }}" style="color: var(--accent); text-decoration: none;">
                                                {{ $related['email'] ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td>{{ $related['user_trust_score']['score'] ?? 'N/A' ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <!-- Same Device -->
                @if(!empty($related_users['same_device']))
                    <div class="card">
                        <h2 style="margin-bottom: 12px;">🖥️ Same Device</h2>
                        <table>
                            <thead>
                                <tr>
                                    <th>User</th>
                                    <th>Trust Score</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach(array_slice($related_users['same_device'], 0, 5) as $related)
                                    <tr>
                                        <td>
                                            <a href="{{ route('admin.fraud.show-user', $related['id'] ?? 0) }}" style="color: var(--accent); text-decoration: none;">
                                                {{ $related['email'] ?? 'N/A' }}
                                            </a>
                                        </td>
                                        <td>{{ $related['user_trust_score']['score'] ?? 'N/A' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
