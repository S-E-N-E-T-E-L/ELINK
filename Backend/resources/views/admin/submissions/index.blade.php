@extends('layouts.app')

@section('content')
<div class="admin-submissions-container">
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
                <a href="{{ route('admin.submissions') }}" class="menu-item active">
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
                <h1>✅ Task Submissions</h1>
                <p>Review and manage task submissions from earners</p>
            </div>

            <!-- Filters -->
            <div class="filters-section">
                <form method="GET" action="{{ route('admin.submissions') }}" class="filters-form">
                    <div class="filter-group">
                        <label>Status</label>
                        <select name="status">
                            <option value="">All Statuses</option>
                            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
                            <option value="verified" {{ request('status') === 'verified' ? 'selected' : '' }}>Verified</option>
                            <option value="rejected" {{ request('status') === 'rejected' ? 'selected' : '' }}>Rejected</option>
                            <option value="paid" {{ request('status') === 'paid' ? 'selected' : '' }}>Paid</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>From Date</label>
                        <input type="date" name="date_from" value="{{ request('date_from') }}">
                    </div>

                    <div class="filter-group">
                        <label>To Date</label>
                        <input type="date" name="date_to" value="{{ request('date_to') }}">
                    </div>

                    <div class="filter-group">
                        <label>Search</label>
                        <input type="text" name="search" placeholder="Task or user..." value="{{ request('search') }}">
                    </div>

                    <div class="filter-group">
                        <label>Sort By</label>
                        <select name="sort_by">
                            <option value="created_at" {{ request('sort_by') === 'created_at' ? 'selected' : '' }}>Date</option>
                            <option value="amount_earned" {{ request('sort_by') === 'amount_earned' ? 'selected' : '' }}>Amount</option>
                            <option value="status" {{ request('sort_by') === 'status' ? 'selected' : '' }}>Status</option>
                        </select>
                    </div>

                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="{{ route('admin.submissions') }}" class="btn-reset">Reset</a>
                </form>
            </div>

            <!-- Submissions Table -->
            <div class="submissions-section">
                <div class="section-stats">
                    <span class="stat">Total: <strong>{{ $submissions->total() }}</strong></span>
                </div>

                @if($submissions->count() > 0)
                    <div class="table-wrapper">
                        <table class="submissions-table">
                            <thead>
                                <tr>
                                    <th>Task</th>
                                    <th>Earner</th>
                                    <th>Type</th>
                                    <th>Amount</th>
                                    <th>Status</th>
                                    <th>Submitted</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($submissions as $submission)
                                    <tr class="status-{{ $submission->status }}">
                                        <td class="cell-task">
                                            <div class="task-name">{{ Str::limit($submission->task->title, 30) }}</div>
                                            <div class="task-meta">{{ $submission->task->category }}</div>
                                        </td>
                                        <td class="cell-user">
                                            <div>{{ $submission->user->name }}</div>
                                            <div class="cell-meta">{{ $submission->user->email }}</div>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $submission->task->task_type }}">
                                                {{ ucfirst(str_replace('_', ' ', $submission->task->task_type)) }}
                                            </span>
                                        </td>
                                        <td class="cell-amount">${{ number_format($submission->amount_earned, 2) }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $submission->status }}">
                                                {{ ucfirst($submission->status) }}
                                            </span>
                                        </td>
                                        <td class="cell-date">{{ $submission->created_at->format('M d, Y') }}</td>
                                        <td class="cell-action">
                                            <a href="{{ route('admin.submission-detail', $submission->id) }}" class="btn-review">Review</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $submissions->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">📭</div>
                        <p>No submissions found</p>
                    </div>
                @endif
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

.admin-submissions-container {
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

/* Filters */
.filters-section {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
    margin-bottom: 2rem;
}

.filters-form {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    align-items: end;
}

.filter-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.filter-group label {
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.9rem;
}

.filter-group input,
.filter-group select {
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
    font-size: 0.9rem;
}

.filter-group input:focus,
.filter-group select:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-filter,
.btn-reset {
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
}

.btn-filter {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
}

.btn-filter:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.btn-reset {
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
}

.btn-reset:hover {
    background: rgba(148, 163, 184, 0.3);
}

/* Submissions Section */
.submissions-section {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
}

.section-stats {
    margin-bottom: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.stat {
    color: #94a3b8;
}

.stat strong {
    color: #f1f5f9;
    font-weight: 700;
}

/* Table */
.table-wrapper {
    overflow-x: auto;
}

.submissions-table {
    width: 100%;
    border-collapse: collapse;
}

.submissions-table thead {
    background: rgba(15, 23, 42, 0.5);
    border-bottom: 2px solid rgba(148, 163, 184, 0.2);
}

.submissions-table th {
    padding: 1rem;
    text-align: left;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.submissions-table tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    transition: all 0.3s;
}

.submissions-table tbody tr:hover {
    background: rgba(59, 130, 246, 0.1);
}

.submissions-table td {
    padding: 1rem;
    color: #cbd5e1;
}

.cell-task {
    font-weight: 500;
}

.task-name {
    color: #f1f5f9;
    margin-bottom: 0.25rem;
}

.task-meta,
.cell-meta {
    font-size: 0.85rem;
    color: #94a3b8;
}

.cell-user {
    font-size: 0.9rem;
}

.cell-amount {
    font-weight: 700;
    color: #10b981;
}

.cell-date {
    font-size: 0.9rem;
    color: #94a3b8;
}

.cell-action {
    text-align: center;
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

/* Status Badges */
.status-badge {
    display: inline-block;
    padding: 0.4rem 0.8rem;
    border-radius: 6px;
    font-size: 0.8rem;
    font-weight: 600;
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

.status-paid {
    background: rgba(59, 130, 246, 0.2);
    color: #60a5fa;
}

.btn-review {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    padding: 0.5rem 1rem;
    border: none;
    border-radius: 4px;
    text-decoration: none;
    font-weight: 600;
    font-size: 0.85rem;
    cursor: pointer;
    transition: all 0.3s;
    display: inline-block;
}

.btn-review:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

/* Pagination */
.pagination-wrapper {
    margin-top: 2rem;
    display: flex;
    justify-content: center;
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

    .filters-form {
        grid-template-columns: 1fr;
    }

    .table-wrapper {
        font-size: 0.85rem;
    }

    .submissions-table th,
    .submissions-table td {
        padding: 0.75rem;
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
