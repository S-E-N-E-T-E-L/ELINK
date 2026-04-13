@extends('layouts.app')

@section('content')
<div class="admin-users-container">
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
            <div class="content-header">
                <h1>👥 User Management</h1>
                <p>Manage accounts, monitor activity, and handle suspensions</p>
            </div>

            <!-- Filters -->
            <div class="filters-section">
                <form method="GET" action="{{ route('admin.users') }}" class="filters-form">
                    <div class="filter-group">
                        <label>User Type</label>
                        <select name="account_type">
                            <option value="">All Types</option>
                            <option value="earner" {{ request('account_type') === 'earner' ? 'selected' : '' }}>Earner</option>
                            <option value="business" {{ request('account_type') === 'business' ? 'selected' : '' }}>Business Owner</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Account Status</label>
                        <select name="status">
                            <option value="">All Statuses</option>
                            <option value="active" {{ request('status') === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ request('status') === 'suspended' ? 'selected' : '' }}>Suspended</option>
                        </select>
                    </div>

                    <div class="filter-group">
                        <label>Search</label>
                        <input type="text" name="search" placeholder="Name or email..." value="{{ request('search') }}">
                    </div>

                    <button type="submit" class="btn-filter">Filter</button>
                    <a href="{{ route('admin.users') }}" class="btn-reset">Reset</a>
                </form>
            </div>

            <!-- Users Table -->
            <div class="users-section">
                <div class="section-stats">
                    <span class="stat">Total: <strong>{{ $users->total() }}</strong></span>
                </div>

                @if($users->count() > 0)
                    <div class="table-wrapper">
                        <table class="users-table">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Type</th>
                                    <th>Email</th>
                                    <th>Status</th>
                                    <th>Balance</th>
                                    <th>Joined</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($users as $user)
                                    <tr class="status-{{ $user->is_suspended ? 'suspended' : 'active' }}">
                                        <td class="cell-user">
                                            <div class="user-avatar">{{ substr($user->name, 0, 1) }}</div>
                                            <div>{{ $user->name }}</div>
                                        </td>
                                        <td>
                                            <span class="badge badge-{{ $user->account_type }}">
                                                {{ ucfirst($user->account_type) }}
                                            </span>
                                        </td>
                                        <td class="cell-email">{{ $user->email }}</td>
                                        <td>
                                            <span class="status-badge status-{{ $user->is_suspended ? 'suspended' : 'active' }}">
                                                {{ $user->is_suspended ? 'Suspended' : 'Active' }}
                                            </span>
                                        </td>
                                        <td class="cell-balance">
                                            @if($user->account_type === 'earner')
                                                ${{ number_format($user->earner_balance ?? 0, 2) }}
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td class="cell-date">{{ $user->created_at->format('M d, Y') }}</td>
                                        <td class="cell-action">
                                            <a href="{{ route('admin.user-detail', $user->id) }}" class="btn-view">View</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="pagination-wrapper">
                        {{ $users->appends(request()->query())->links() }}
                    </div>
                @else
                    <div class="empty-state">
                        <div class="empty-icon">👤</div>
                        <p>No users found</p>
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

.admin-users-container {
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

/* Users Section */
.users-section {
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

.users-table {
    width: 100%;
    border-collapse: collapse;
}

.users-table thead {
    background: rgba(15, 23, 42, 0.5);
    border-bottom: 2px solid rgba(148, 163, 184, 0.2);
}

.users-table th {
    padding: 1rem;
    text-align: left;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.users-table tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    transition: all 0.3s;
}

.users-table tbody tr:hover {
    background: rgba(59, 130, 246, 0.1);
}

.users-table td {
    padding: 1rem;
    color: #cbd5e1;
}

.cell-user {
    display: flex;
    align-items: center;
    gap: 1rem;
    font-weight: 500;
}

.user-avatar {
    width: 40px;
    height: 40px;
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

.cell-email {
    font-size: 0.9rem;
    color: #94a3b8;
}

.cell-balance {
    text-align: center;
    font-weight: 500;
}

.text-muted {
    color: #64748b;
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

.badge-earner {
    background: rgba(168, 85, 247, 0.2);
    color: #c084fc;
}

.badge-business {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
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

.btn-view {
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

.btn-view:hover {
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

    .users-table th,
    .users-table td {
        padding: 0.75rem;
    }

    .navbar-left {
        gap: 1rem;
    }

    .navbar-right {
        gap: 1rem;
    }

    .cell-user {
        gap: 0.5rem;
    }

    .user-avatar {
        width: 35px;
        height: 35px;
        font-size: 0.8rem;
    }
}
</style>
@endsection
