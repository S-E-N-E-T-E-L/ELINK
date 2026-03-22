@extends('layouts.app')

@section('content')
<div class="admin-dashboard-container">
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

    <!-- Sidebar Navigation -->
    <div class="admin-sidebar">
        <div class="sidebar-menu">
            <a href="{{ route('admin.dashboard') }}" class="menu-item active">
                <span class="icon">📊</span> Dashboard
            </a>
            <a href="{{ route('admin.submissions') }}" class="menu-item">
                <span class="icon">✅</span> Submissions
            </a>
            <a href="{{ route('admin.payouts') }}" class="menu-item">
                <span class="icon">💰</span> Payouts
            </a>
            <a href="{{ route('admin.users') }}" class="menu-item">
                <span class="icon">👥</span> Users
            </a>
            <a href="{{ route('admin.analytics') }}" class="menu-item">
                <span class="icon">📈</span> Analytics
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="admin-content">
        <div class="content-header">
            <h1>📊 Admin Dashboard</h1>
            <p>Welcome back! Here's your system overview.</p>
        </div>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <!-- Submissions Stats -->
            <div class="stat-card pending">
                <div class="stat-icon">⏳</div>
                <div class="stat-info">
                    <div class="stat-label">Pending Submissions</div>
                    <div class="stat-value">{{ $stats['pending_submissions'] }}</div>
                </div>
                <a href="{{ route('admin.submissions', ['status' => 'pending']) }}" class="stat-link">Review →</a>
            </div>

            <div class="stat-card verified">
                <div class="stat-icon">✓</div>
                <div class="stat-info">
                    <div class="stat-label">Verified Submissions</div>
                    <div class="stat-value">{{ $stats['verified_submissions'] }}</div>
                </div>
            </div>

            <div class="stat-card rejected">
                <div class="stat-icon">✗</div>
                <div class="stat-info">
                    <div class="stat-label">Rejected Submissions</div>
                    <div class="stat-value">{{ $stats['rejected_submissions'] }}</div>
                </div>
            </div>

            <div class="stat-card paid">
                <div class="stat-icon">💳</div>
                <div class="stat-info">
                    <div class="stat-label">Paid Submissions</div>
                    <div class="stat-value">{{ $stats['paid_submissions'] }}</div>
                </div>
            </div>

            <!-- Payout Stats -->
            <div class="stat-card payout">
                <div class="stat-icon">💸</div>
                <div class="stat-info">
                    <div class="stat-label">Pending Payouts</div>
                    <div class="stat-value">{{ $stats['pending_payouts'] }}</div>
                </div>
                <a href="{{ route('admin.payouts', ['status' => 'pending']) }}" class="stat-link">Process →</a>
            </div>

            <!-- User Stats -->
            <div class="stat-card users">
                <div class="stat-icon">👥</div>
                <div class="stat-info">
                    <div class="stat-label">Total Users</div>
                    <div class="stat-value">{{ $stats['total_users'] }}</div>
                </div>
            </div>

            <div class="stat-card business">
                <div class="stat-icon">🏢</div>
                <div class="stat-info">
                    <div class="stat-label">Businesses</div>
                    <div class="stat-value">{{ $stats['total_businesses'] }}</div>
                </div>
            </div>

            <div class="stat-card earner">
                <div class="stat-icon">💼</div>
                <div class="stat-info">
                    <div class="stat-label">Earners</div>
                    <div class="stat-value">{{ $stats['total_earners'] }}</div>
                </div>
            </div>
        </div>

        <!-- Recent Submissions -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>🔄 Recent Pending Submissions</h2>
                <a href="{{ route('admin.submissions') }}" class="view-all">View All →</a>
            </div>

            @if($recentSubmissions->count() > 0)
                <div class="submissions-list">
                    @foreach($recentSubmissions as $submission)
                        <div class="submission-item">
                            <div class="item-info">
                                <div class="item-title">{{ $submission->task->title }}</div>
                                <div class="item-meta">
                                    <span class="meta-badge">{{ $submission->user->name }}</span>
                                    <span class="meta-date">{{ $submission->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="item-amount">
                                <span class="amount">${{ number_format($submission->amount_earned, 2) }}</span>
                                <span class="task-type badge-{{ $submission->task->task_type }}">
                                    {{ ucfirst(str_replace('_', ' ', $submission->task->task_type)) }}
                                </span>
                            </div>
                            <a href="{{ route('admin.submission-detail', $submission->id) }}" class="btn-review">Review</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">✅</div>
                    <p>No pending submissions. Great job!</p>
                </div>
            @endif
        </div>

        <!-- Pending Payouts -->
        <div class="dashboard-section">
            <div class="section-header">
                <h2>💰 Pending Payout Requests</h2>
                <a href="{{ route('admin.payouts') }}" class="view-all">View All →</a>
            </div>

            @if($pendingPayouts->count() > 0)
                <div class="payouts-list">
                    @foreach($pendingPayouts as $payout)
                        <div class="payout-item">
                            <div class="item-info">
                                <div class="item-title">{{ $payout->user->name }}</div>
                                <div class="item-meta">
                                    <span class="meta-badge">{{ ucfirst($payout->payout_method) }}</span>
                                    <span class="meta-date">{{ $payout->requested_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="item-amount">
                                <span class="amount">${{ number_format($payout->amount, 2) }}</span>
                            </div>
                            <a href="{{ route('admin.payout-detail', $payout->id) }}" class="btn-process">Process</a>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-icon">✓</div>
                    <p>No pending payouts.</p>
                </div>
            @endif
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

.admin-dashboard-container {
    display: flex;
    min-height: 100vh;
    flex-direction: column;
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
    font-weight: bold;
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
}

.content-header {
    margin-bottom: 2rem;
}

.content-header h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.content-header p {
    color: #94a3b8;
}

/* Stats Grid */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.stat-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
    display: flex;
    align-items: center;
    gap: 1rem;
    transition: all 0.3s;
    position: relative;
    overflow: hidden;
}

.stat-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--color-start), var(--color-end));
}

.stat-card.pending {
    --color-start: #f59e0b;
    --color-end: #fbbf24;
    border-top-color: #f59e0b;
}

.stat-card.verified {
    --color-start: #10b981;
    --color-end: #34d399;
    border-top-color: #10b981;
}

.stat-card.rejected {
    --color-start: #ef4444;
    --color-end: #f87171;
    border-top-color: #ef4444;
}

.stat-card.paid {
    --color-start: #3b82f6;
    --color-end: #60a5fa;
    border-top-color: #3b82f6;
}

.stat-card.payout {
    --color-start: #8b5cf6;
    --color-end: #c084fc;
    border-top-color: #8b5cf6;
}

.stat-card.users {
    --color-start: #06b6d4;
    --color-end: #22d3ee;
    border-top-color: #06b6d4;
}

.stat-card.business {
    --color-start: #ec4899;
    --color-end: #f472b6;
    border-top-color: #ec4899;
}

.stat-card.earner {
    --color-start: #14b8a6;
    --color-end: #2dd4bf;
    border-top-color: #14b8a6;
}

.stat-card:hover {
    border-color: rgba(59, 130, 246, 0.5);
    transform: translateY(-4px);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.1);
}

.stat-icon {
    font-size: 2.5rem;
}

.stat-info {
    flex: 1;
}

.stat-label {
    color: #94a3b8;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.25rem;
}

.stat-value {
    font-size: 1.75rem;
    font-weight: 700;
    color: #f1f5f9;
}

.stat-link {
    color: #60a5fa;
    text-decoration: none;
    font-size: 0.9rem;
    font-weight: 600;
    white-space: nowrap;
    transition: all 0.3s;
}

.stat-link:hover {
    transform: translateX(4px);
}

/* Dashboard Sections */
.dashboard-section {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
    margin-bottom: 2rem;
}

.section-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.section-header h2 {
    font-size: 1.25rem;
    color: #f1f5f9;
}

.view-all {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.view-all:hover {
    transform: translateX(4px);
}

/* Lists */
.submissions-list,
.payouts-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.submission-item,
.payout-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1.5rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 8px;
    border-left: 4px solid #3b82f6;
    transition: all 0.3s;
}

.submission-item:hover,
.payout-item:hover {
    background: rgba(15, 23, 42, 0.8);
    border-left-color: #60a5fa;
}

.item-info {
    flex: 1;
}

.item-title {
    font-weight: 600;
    color: #f1f5f9;
    margin-bottom: 0.5rem;
}

.item-meta {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.meta-badge {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-size: 0.8rem;
    font-weight: 600;
}

.meta-date {
    color: #94a3b8;
    font-size: 0.85rem;
}

.task-type {
    padding: 0.3rem 0.6rem;
    border-radius: 4px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
}

.badge-app_download {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.badge-website_visit {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.badge-survey {
    background: rgba(249, 115, 22, 0.2);
    color: #fb923c;
}

.badge-registration {
    background: rgba(168, 85, 247, 0.2);
    color: #c084fc;
}

.badge-custom {
    background: rgba(236, 72, 153, 0.2);
    color: #f472b6;
}

.item-amount {
    display: flex;
    flex-direction: column;
    align-items: flex-end;
    gap: 0.5rem;
}

.amount {
    font-size: 1.25rem;
    font-weight: 700;
    color: #10b981;
}

.btn-review,
.btn-process {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-review:hover,
.btn-process:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

/* Empty State */
.empty-state {
    text-align: center;
    padding: 3rem 2rem;
    color: #94a3b8;
}

.empty-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        display: none;
    }

    .admin-content {
        margin-left: 0;
    }

    .stats-grid {
        grid-template-columns: 1fr;
    }

    .submission-item,
    .payout-item {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .item-amount {
        align-items: flex-start;
    }

    .navbar-left {
        gap: 1rem;
    }

    .navbar-right {
        gap: 1rem;
    }
}

@media (max-width: 1024px) {
    .admin-content {
        margin-left: 0;
        padding: 1rem;
    }

    .admin-sidebar {
        width: 200px;
    }

    .admin-content {
        margin-left: 200px;
    }
}
</style>
@endsection
