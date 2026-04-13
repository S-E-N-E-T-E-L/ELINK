@extends('layouts.app')

@section('content')
<div class="admin-user-detail-container">
    <!-- Navigation -->
    <nav class="admin-navbar">
        <div class="navbar-left">
            <a href="/" class="logo">
                <div class="logo-mark">S</div>
                <span class="logo-text">SENETEL</span>
            </a>
            <span class="admin-badge">Admin Panel</span>
        </div>
        <div class="navbar-right">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <div class="content-wrapper">
        <!-- Sidebar -->
        <div class="admin-sidebar">
            <div class="sidebar-menu">
                <a href="{{ route('admin.dashboard') }}" class="menu-item">
                    <span class="icon">📊</span> Dashboard
                </a>
                <a href="{{ route('admin.submissions') }}" class="menu-item">
                    <span class="icon">✅</span> Submissions
                </a>
                <a href="{{ route('admin.payouts') }}" class="menu-item">
                    <span class="icon">💰</span> Payouts
                </a>
                <a href="{{ route('admin.users') }}" class="menu-item active">
                    <span class="icon">👥</span> Users
                </a>
                <a href="{{ route('admin.analytics') }}" class="menu-item">
                    <span class="icon">📈</span> Analytics
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <!-- Header -->
            <div class="content-header">
                <div class="header-top">
                    <a href="{{ route('admin.users') }}" class="back-link">← Back to Users</a>
                    <h1>👤 User Profile</h1>
                </div>
            </div>

            <div class="detail-wrapper">
                <!-- Profile Card -->
                <div class="profile-card">
                    <div class="profile-header">
                        <div class="profile-avatar">{{ substr($user->name, 0, 1) }}</div>
                        <div class="profile-info">
                            <h2>{{ $user->name }}</h2>
                            <p>{{ $user->email }}</p>
                            <div class="profile-badges">
                                <span class="badge badge-{{ $user->account_type }}">
                                    {{ ucfirst($user->account_type) }}
                                </span>
                                <span class="status-badge status-{{ $user->is_suspended ? 'suspended' : 'active' }}">
                                    {{ $user->is_suspended ? 'Suspended' : 'Active' }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Account Details -->
                <div class="detail-card">
                    <h2>Account Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Account Type</label>
                            <span class="value">{{ ucfirst($user->account_type) }}</span>
                        </div>
                        <div class="info-item">
                            <label>Email Address</label>
                            <span class="value">{{ $user->email }}</span>
                        </div>
                        <div class="info-item">
                            <label>Account Status</label>
                            <span class="value">
                                <span class="status-badge status-{{ $user->is_suspended ? 'suspended' : 'active' }}">
                                    {{ $user->is_suspended ? 'Suspended' : 'Active' }}
                                </span>
                            </span>
                        </div>
                        <div class="info-item">
                            <label>Date Joined</label>
                            <span class="value">{{ $user->created_at->format('M d, Y H:i') }}</span>
                        </div>
                        <div class="info-item">
                            <label>Last Login</label>
                            <span class="value">{{ $user->last_login_at ? $user->last_login_at->format('M d, Y H:i') : 'Never' }}</span>
                        </div>
                        <div class="info-item">
                            <label>Account Verified</label>
                            <span class="value">{{ $user->email_verified_at ? 'Yes ✓' : 'No' }}</span>
                        </div>
                    </div>
                </div>

                <!-- Earner Statistics (if earner) -->
                @if($user->account_type === 'earner')
                    <div class="detail-card">
                        <h2>💰 Earnings & Activity</h2>
                        <div class="stats-grid">
                            <div class="stat-box">
                                <div class="stat-label">Total Earned</div>
                                <div class="stat-value">${{ number_format($user->earner_balance ?? 0, 2) }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Referral Balance</div>
                                <div class="stat-value">${{ number_format($user->referral_balance ?? 0, 2) }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Completed Tasks</div>
                                <div class="stat-value">{{ $completedTasks }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Total Submissions</div>
                                <div class="stat-value">{{ $totalSubmissions }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Verified Rate</div>
                                <div class="stat-value">{{ $totalSubmissions > 0 ? round(($completedTasks / $totalSubmissions) * 100) : 0 }}%</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Payout Requests</div>
                                <div class="stat-value">{{ $payoutRequests }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Submissions -->
                    <div class="detail-card">
                        <h2>Recent Submissions</h2>
                        @if($recentSubmissions->count() > 0)
                            <div class="submissions-table-wrapper">
                                <table class="submissions-history">
                                    <thead>
                                        <tr>
                                            <th>Task</th>
                                            <th>Amount</th>
                                            <th>Status</th>
                                            <th>Submitted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentSubmissions as $submission)
                                            <tr>
                                                <td>
                                                    <div>{{ $submission->task->title }}</div>
                                                    <div class="meta-text">{{ $submission->task->category }}</div>
                                                </td>
                                                <td>${{ number_format($submission->amount, 2) }}</td>
                                                <td>
                                                    <span class="status-badge status-{{ $submission->status }}">
                                                        {{ ucfirst($submission->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $submission->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state-mini">No submissions yet</div>
                        @endif
                    </div>
                @else
                    <!-- Business Statistics (if business) -->
                    <div class="detail-card">
                        <h2>📊 Business Activity</h2>
                        <div class="stats-grid">
                            <div class="stat-box">
                                <div class="stat-label">Total Tasks Posted</div>
                                <div class="stat-value">{{ $totalTasks }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Active Tasks</div>
                                <div class="stat-value">{{ $activeTasks }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Completed Tasks</div>
                                <div class="stat-value">{{ $completedTasksByBusiness }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Total Submissions Received</div>
                                <div class="stat-value">{{ $totalSubmissionsByBusiness }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Verified Submissions</div>
                                <div class="stat-value">{{ $verifiedSubmissionsByBusiness }}</div>
                            </div>
                            <div class="stat-box">
                                <div class="stat-label">Spent</div>
                                <div class="stat-value">${{ number_format($totalSpent, 2) }}</div>
                            </div>
                        </div>
                    </div>

                    <!-- Recent Tasks -->
                    <div class="detail-card">
                        <h2>Recent Tasks</h2>
                        @if($recentTasks->count() > 0)
                            <div class="tasks-table-wrapper">
                                <table class="tasks-history">
                                    <thead>
                                        <tr>
                                            <th>Title</th>
                                            <th>Type</th>
                                            <th>Reward</th>
                                            <th>Status</th>
                                            <th>Posted</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($recentTasks as $task)
                                            <tr>
                                                <td>
                                                    <div>{{ $task->title }}</div>
                                                    <div class="meta-text">{{ $task->category }}</div>
                                                </td>
                                                <td>
                                                    <span class="badge badge-type">
                                                        {{ ucfirst(str_replace('_', ' ', $task->task_type)) }}
                                                    </span>
                                                </td>
                                                <td>${{ number_format($task->reward, 2) }}</td>
                                                <td>
                                                    <span class="status-badge status-{{ $task->status }}">
                                                        {{ ucfirst($task->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $task->created_at->format('M d, Y') }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="empty-state-mini">No tasks posted yet</div>
                        @endif
                    </div>
                @endif

                <!-- Account Management -->
                <div class="actions-section">
                    @if($user->is_suspended)
                        <div class="action-card unsuspend-card">
                            <h3>🔓 Reactivate Account</h3>
                            <p>Re-enable this user's account so they can log in and continue using the platform.</p>
                            <form method="POST" action="{{ route('admin.unsuspend-user', $user->id) }}" class="action-form">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn-unsuspend">Reactivate Account</button>
                            </form>
                        </div>
                    @else
                        <div class="action-card suspend-card">
                            <h3>🔒 Suspend Account</h3>
                            <p>Disable this user's account. They will no longer be able to log in.</p>
                            <form method="POST" action="{{ route('admin.suspend-user', $user->id) }}" class="action-form" onsubmit="return confirm('Are you sure you want to suspend this account?');">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn-suspend">Suspend Account</button>
                            </form>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Inter', -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif;
    background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
    color: #e2e8f0;
    min-height: 100vh;
}

.admin-user-detail-container {
    display: flex;
    flex-direction: column;
    min-height: 100vh;
}

/* Navigation */
.admin-navbar {
    background: rgba(15, 23, 42, 0.95);
    backdrop-filter: blur(10px);
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
    padding: 1.5rem 2rem;
    display: flex;
    justify-content: space-between;
    align-items: center;
    position: sticky;
    top: 0;
    z-index: 100;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.navbar-left {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.logo {
    display: flex;
    align-items: center;
    gap: 1rem;
    text-decoration: none;
    font-weight: 700;
}

.logo-mark {
    width: 40px;
    height: 40px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-size: 1.25rem;
}

.logo-text {
    font-size: 1.25rem;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.admin-badge {
    background: rgba(239, 68, 68, 0.2);
    color: #fca5a5;
    padding: 0.4rem 0.8rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.navbar-right {
    display: flex;
    align-items: center;
    gap: 2rem;
}

.user-name {
    font-weight: 500;
    color: #cbd5e1;
}

.logout-btn {
    background: #ef4444;
    color: white;
    border: none;
    padding: 0.5rem 1.5rem;
    border-radius: 6px;
    cursor: pointer;
    font-weight: 500;
    transition: all 0.3s;
}

.logout-btn:hover {
    background: #dc2626;
    transform: translateY(-2px);
}

.content-wrapper {
    display: flex;
    flex: 1;
}

/* Sidebar */
.admin-sidebar {
    position: fixed;
    left: 0;
    top: 70px;
    width: 250px;
    height: calc(100vh - 70px);
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border-right: 1px solid rgba(148, 163, 184, 0.2);
    padding: 2rem 0;
    overflow-y: auto;
}

.sidebar-menu {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.menu-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem 1.5rem;
    color: #cbd5e1;
    text-decoration: none;
    transition: all 0.3s;
    border-left: 3px solid transparent;
}

.menu-item:hover {
    background: rgba(59, 130, 246, 0.1);
    color: #f1f5f9;
    border-left-color: #3b82f6;
}

.menu-item.active {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    border-left-color: #3b82f6;
}

.menu-item .icon {
    display: inline-block;
    width: 24px;
}

/* Main Content */
.admin-content {
    margin-left: 250px;
    padding: 2rem;
    flex: 1;
}

.content-header {
    margin-bottom: 2rem;
}

.header-top {
    display: flex;
    align-items: center;
    gap: 1rem;
    margin-bottom: 1rem;
}

.back-link {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.back-link:hover {
    color: #93c5fd;
}

.content-header h1 {
    font-size: 2rem;
}

/* Detail Wrapper */
.detail-wrapper {
    display: grid;
    gap: 2rem;
}

.profile-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
}

.profile-header {
    display: flex;
    align-items: flex-start;
    gap: 2rem;
}

.profile-avatar {
    width: 100px;
    height: 100px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 2.5rem;
    flex-shrink: 0;
}

.profile-info {
    flex: 1;
}

.profile-info h2 {
    font-size: 1.8rem;
    margin-bottom: 0.5rem;
    color: #f1f5f9;
}

.profile-info p {
    color: #94a3b8;
    margin-bottom: 1rem;
}

.profile-badges {
    display: flex;
    gap: 1rem;
    flex-wrap: wrap;
}

.detail-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.detail-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-item label {
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
}

.info-item .value {
    color: #f1f5f9;
    font-weight: 500;
}

/* Badges */
.badge {
    display: inline-block;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-earner {
    background: rgba(168, 85, 247, 0.2);
    color: #c084fc;
}

.badge-business {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.badge-type {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-active {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.status-suspended {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

.status-pending {
    background: rgba(249, 115, 22, 0.2);
    color: #fb923c;
}

.status-verified {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.status-rejected {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

.status-active {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.status-completed {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
    gap: 1.5rem;
}

.stat-box {
    background: rgba(15, 23, 42, 0.5);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 8px;
    padding: 1.5rem;
    text-align: center;
}

.stat-label {
    color: #94a3b8;
    font-size: 0.85rem;
    font-weight: 600;
    margin-bottom: 0.75rem;
}

.stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    color: #60a5fa;
}

/* Tables */
.submissions-table-wrapper,
.tasks-table-wrapper {
    overflow-x: auto;
}

.submissions-history,
.tasks-history {
    width: 100%;
    border-collapse: collapse;
}

.submissions-history thead,
.tasks-history thead {
    background: rgba(15, 23, 42, 0.5);
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.submissions-history th,
.tasks-history th {
    padding: 0.75rem;
    text-align: left;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.8rem;
}

.submissions-history tbody tr,
.tasks-history tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    transition: background 0.3s;
}

.submissions-history tbody tr:hover,
.tasks-history tbody tr:hover {
    background: rgba(59, 130, 246, 0.1);
}

.submissions-history td,
.tasks-history td {
    padding: 0.75rem;
    color: #cbd5e1;
}

.meta-text {
    font-size: 0.85rem;
    color: #94a3b8;
    margin-top: 0.25rem;
}

/* Empty State */
.empty-state-mini {
    text-align: center;
    padding: 2rem;
    color: #94a3b8;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 8px;
}

/* Actions Section */
.actions-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
}

.action-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.action-card h3 {
    margin-bottom: 0.5rem;
    font-size: 1.1rem;
}

.suspend-card h3 {
    color: #f87171;
}

.unsuspend-card h3 {
    color: #4ade80;
}

.action-card p {
    color: #94a3b8;
    margin-bottom: 1.5rem;
    font-size: 0.9rem;
    line-height: 1.5;
}

.action-form {
    display: flex;
    flex-direction: column;
}

.btn-suspend,
.btn-unsuspend {
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-suspend {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-suspend:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

.btn-unsuspend {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
}

.btn-unsuspend:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        display: none;
    }

    .admin-content {
        margin-left: 0;
    }

    .profile-header {
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .profile-info h2 {
        font-size: 1.5rem;
    }

    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }

    .actions-section {
        grid-template-columns: 1fr;
    }

    .navbar-left {
        gap: 1rem;
    }

    .navbar-right {
        gap: 1rem;
    }
}
</style>
@endsection
