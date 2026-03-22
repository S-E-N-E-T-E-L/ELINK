@extends('layouts.app')

@section('content')
<div class="admin-analytics-container">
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
                <a href="{{ route('admin.users') }}" class="menu-item">
                    <span class="icon">👥</span> Users
                </a>
                <a href="{{ route('admin.analytics') }}" class="menu-item active">
                    <span class="icon">📈</span> Analytics
                </a>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-content">
            <div class="content-header">
                <h1>📈 Analytics & Insights</h1>
                <p>Platform performance and user activity insights</p>
            </div>

            <!-- Key Metrics -->
            <div class="metrics-grid">
                <div class="metric-card">
                    <div class="metric-label">Total Platform Revenue</div>
                    <div class="metric-value">${{ number_format($totalRevenue ?? 0, 2) }}</div>
                    <div class="metric-sub">All verified task rewards</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Active Users</div>
                    <div class="metric-value">{{ $activeUsers ?? 0 }}</div>
                    <div class="metric-sub">Not suspended</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Avg Verification Rate</div>
                    <div class="metric-value">{{ $avgVerificationRate ?? 0 }}%</div>
                    <div class="metric-sub">Verified / Total submissions</div>
                </div>
                <div class="metric-card">
                    <div class="metric-label">Pending Payouts</div>
                    <div class="metric-value">${{ number_format($pendingPayoutAmount ?? 0, 2) }}</div>
                    <div class="metric-sub">{{ $pendingPayoutCount ?? 0 }} requests</div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="charts-grid">
                <!-- Submissions by Status -->
                <div class="chart-card">
                    <h2>Submissions by Status</h2>
                    <div class="simple-chart">
                        <div class="chart-row">
                            <div class="chart-label">Pending</div>
                            <div class="chart-bar-container">
                                <div class="chart-bar pending" style="width: {{ isset($submissionsByStatus['pending']) && $submissionsByStatus['pending'] > 0 ? min(($submissionsByStatus['pending'] / max($submissionsByStatus['pending'] ?? 1, $submissionsByStatus['verified'] ?? 1, $submissionsByStatus['rejected'] ?? 1) * 100), 100) : 0 }}%;"></div>
                            </div>
                            <div class="chart-value">{{ $submissionsByStatus['pending'] ?? 0 }}</div>
                        </div>
                        <div class="chart-row">
                            <div class="chart-label">Verified</div>
                            <div class="chart-bar-container">
                                <div class="chart-bar verified" style="width: {{ isset($submissionsByStatus['verified']) && $submissionsByStatus['verified'] > 0 ? min(($submissionsByStatus['verified'] / max($submissionsByStatus['pending'] ?? 1, $submissionsByStatus['verified'] ?? 1, $submissionsByStatus['rejected'] ?? 1) * 100), 100) : 0 }}%;"></div>
                            </div>
                            <div class="chart-value">{{ $submissionsByStatus['verified'] ?? 0 }}</div>
                        </div>
                        <div class="chart-row">
                            <div class="chart-label">Rejected</div>
                            <div class="chart-bar-container">
                                <div class="chart-bar rejected" style="width: {{ isset($submissionsByStatus['rejected']) && $submissionsByStatus['rejected'] > 0 ? min(($submissionsByStatus['rejected'] / max($submissionsByStatus['pending'] ?? 1, $submissionsByStatus['verified'] ?? 1, $submissionsByStatus['rejected'] ?? 1) * 100), 100) : 0 }}%;"></div>
                            </div>
                            <div class="chart-value">{{ $submissionsByStatus['rejected'] ?? 0 }}</div>
                        </div>
                    </div>
                </div>

                <!-- Tasks by Category -->
                <div class="chart-card">
                    <h2>Tasks by Category</h2>
                    <div class="simple-chart">
                        @if(isset($tasksByCategory) && $tasksByCategory->count() > 0)
                            @foreach($tasksByCategory as $item)
                                <div class="chart-row">
                                    <div class="chart-label">{{ $item->category }}</div>
                                    <div class="chart-bar-container">
                                        <div class="chart-bar category" style="width: {{ $item->count > 0 ? min(($item->count / $tasksByCategory->max('count') * 100), 100) : 0 }}%;"></div>
                                    </div>
                                    <div class="chart-value">{{ $item->count }}</div>
                                </div>
                            @endforeach
                        @else
                            <p class="no-data">No task data available</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Performance Tables -->
            <div class="performance-grid">
                <!-- Top Earners -->
                <div class="performance-card">
                    <h2>🏆 Top Earners</h2>
                    @if(isset($topEarners) && $topEarners->count() > 0)
                        <div class="performance-list">
                            @foreach($topEarners as $index => $earner)
                                <div class="performance-item">
                                    <div class="rank">{{ $index + 1 }}</div>
                                    <div class="performance-info">
                                        <div class="name">{{ $earner->name }}</div>
                                        <div class="meta">{{ $earner->verified_count ?? 0 }} verified</div>
                                    </div>
                                    <div class="amount">${{ number_format($earner->total_earned ?? 0, 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data">No earner data available</div>
                    @endif
                </div>

                <!-- Top Businesses -->
                <div class="performance-card">
                    <h2>🚀 Most Active Businesses</h2>
                    @if(isset($topBusinesses) && $topBusinesses->count() > 0)
                        <div class="performance-list">
                            @foreach($topBusinesses as $index => $business)
                                <div class="performance-item">
                                    <div class="rank">{{ $index + 1 }}</div>
                                    <div class="performance-info">
                                        <div class="name">{{ $business->name }}</div>
                                        <div class="meta">{{ $business->task_count ?? 0 }} tasks</div>
                                    </div>
                                    <div class="amount">${{ number_format($business->total_spent ?? 0, 2) }}</div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data">No business data available</div>
                    @endif
                </div>
            </div>

            <!-- User Demographics -->
            <div class="demographics-section">
                <div class="demographics-card">
                    <h2>User Demographics</h2>
                    <div class="demographic-grid">
                        <div class="demographic-item">
                            <div class="demographic-label">Total Users</div>
                            <div class="demographic-value">{{ $totalUsers ?? 0 }}</div>
                            <div class="demographic-breakdown">
                                <span class="earner-count">Earners: <strong>{{ $earnerCount ?? 0 }}</strong></span>
                                <span class="business-count">Businesses: <strong>{{ $businessCount ?? 0 }}</strong></span>
                            </div>
                        </div>
                        <div class="demographic-item">
                            <div class="demographic-label">User Growth</div>
                            <div class="demographic-value">{{ $newUsersThisMonth ?? 0 }}</div>
                            <div class="demographic-breakdown">
                                This month
                            </div>
                        </div>
                        <div class="demographic-item">
                            <div class="demographic-label">Verified Users</div>
                            <div class="demographic-value">{{ $verifiedUsers ?? 0 }}</div>
                            <div class="demographic-breakdown">
                                Email verified
                            </div>
                        </div>
                        <div class="demographic-item">
                            <div class="demographic-label">Suspended Accounts</div>
                            <div class="demographic-value">{{ $suspendedUsers ?? 0 }}</div>
                            <div class="demographic-breakdown">
                                Currently inactive
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Recent Activity -->
            <div class="recent-activity-section">
                <div class="activity-card">
                    <h2>Recent Activity</h2>
                    @if(isset($recentActivity) && count($recentActivity) > 0)
                        <div class="activity-timeline">
                            @foreach($recentActivity as $activity)
                                <div class="activity-item">
                                    <div class="activity-time">{{ $activity['time'] }}</div>
                                    <div class="activity-content">
                                        <div class="activity-title">{{ $activity['title'] }}</div>
                                        <div class="activity-description">{{ $activity['description'] }}</div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="no-data">No recent activity</div>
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

.admin-analytics-container {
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

.content-header h1 {
    font-size: 2rem;
    margin-bottom: 0.5rem;
}

.content-header p {
    color: #94a3b8;
}

/* Metrics Grid */
.metrics-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.metric-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.metric-label {
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    margin-bottom: 0.5rem;
}

.metric-value {
    font-size: 2rem;
    font-weight: 700;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
    margin-bottom: 0.5rem;
}

.metric-sub {
    color: #64748b;
    font-size: 0.85rem;
}

/* Charts Grid */
.charts-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.chart-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.chart-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.simple-chart {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.chart-row {
    display: flex;
    align-items: center;
    gap: 1rem;
}

.chart-label {
    width: 80px;
    color: #cbd5e1;
    font-size: 0.9rem;
    font-weight: 500;
}

.chart-bar-container {
    flex: 1;
    height: 30px;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 6px;
    overflow: hidden;
}

.chart-bar {
    height: 100%;
    border-radius: 6px;
    transition: width 0.3s ease;
}

.chart-bar.pending {
    background: linear-gradient(90deg, #fb923c 0%, #f97316 100%);
}

.chart-bar.verified {
    background: linear-gradient(90deg, #4ade80 0%, #22c55e 100%);
}

.chart-bar.rejected {
    background: linear-gradient(90deg, #f87171 0%, #ef4444 100%);
}

.chart-bar.category {
    background: linear-gradient(90deg, #60a5fa 0%, #3b82f6 100%);
}

.chart-value {
    width: 40px;
    text-align: right;
    color: #f1f5f9;
    font-weight: 600;
}

/* Performance Grid */
.performance-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.performance-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.performance-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.performance-list {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.performance-item {
    display: flex;
    align-items: center;
    gap: 1rem;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 8px;
    transition: all 0.3s;
}

.performance-item:hover {
    background: rgba(59, 130, 246, 0.1);
}

.rank {
    width: 32px;
    height: 32px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 0.9rem;
    flex-shrink: 0;
}

.performance-info {
    flex: 1;
}

.performance-info .name {
    color: #f1f5f9;
    font-weight: 500;
    margin-bottom: 0.25rem;
}

.performance-info .meta {
    color: #94a3b8;
    font-size: 0.85rem;
}

.performance-item .amount {
    color: #8b5cf6;
    font-weight: 700;
}

/* Demographics Section */
.demographics-section {
    margin-bottom: 2rem;
}

.demographics-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.demographics-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.demographic-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
}

.demographic-item {
    background: rgba(15, 23, 42, 0.5);
    border-radius: 8px;
    padding: 1.5rem;
    text-align: center;
}

.demographic-label {
    color: #94a3b8;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    margin-bottom: 0.75rem;
}

.demographic-value {
    font-size: 2rem;
    font-weight: 700;
    color: #60a5fa;
    margin-bottom: 0.75rem;
}

.demographic-breakdown {
    color: #64748b;
    font-size: 0.85rem;
    line-height: 1.5;
}

.earner-count,
.business-count {
    display: block;
    color: #94a3b8;
}

.earner-count strong {
    color: #c084fc;
}

.business-count strong {
    color: #4ade80;
}

/* Recent Activity Section */
.recent-activity-section {
    margin-bottom: 2rem;
}

.activity-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.activity-card h2 {
    font-size: 1.2rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.activity-timeline {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.activity-item {
    display: flex;
    gap: 1rem;
    padding: 1rem;
    background: rgba(15, 23, 42, 0.5);
    border-left: 3px solid #3b82f6;
    border-radius: 4px;
}

.activity-time {
    color: #94a3b8;
    font-size: 0.85rem;
    font-weight: 600;
    min-width: 80px;
}

.activity-content {
    flex: 1;
}

.activity-title {
    color: #f1f5f9;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.activity-description {
    color: #94a3b8;
    font-size: 0.9rem;
}

/* No Data */
.no-data {
    text-align: center;
    padding: 2rem;
    color: #94a3b8;
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        display: none;
    }

    .admin-content {
        margin-left: 0;
        padding: 1rem;
    }

    .metrics-grid {
        grid-template-columns: 1fr;
    }

    .charts-grid {
        grid-template-columns: 1fr;
    }

    .performance-grid {
        grid-template-columns: 1fr;
    }

    .demographic-grid {
        grid-template-columns: 1fr;
    }

    .navbar-left {
        gap: 1rem;
    }

    .navbar-right {
        gap: 1rem;
    }

    .metric-value {
        font-size: 1.5rem;
    }

    .demographic-value {
        font-size: 1.5rem;
    }
}
</style>
@endsection
