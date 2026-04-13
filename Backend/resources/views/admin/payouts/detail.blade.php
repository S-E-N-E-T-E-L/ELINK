@extends('layouts.app')

@section('content')
<div class="admin-payout-detail-container">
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
                <a href="{{ route('admin.payouts') }}" class="menu-item active">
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
            <!-- Header -->
            <div class="content-header">
                <div class="header-top">
                    <a href="{{ route('admin.payouts') }}" class="back-link">← Back to Payouts</a>
                    <h1>💰 Payout Request Details</h1>
                </div>
            </div>

            <div class="detail-wrapper">
                <!-- Payout Info -->
                <div class="detail-card">
                    <h2>Request Information</h2>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Request ID</label>
                            <span class="value">#{{ $payout->id }}</span>
                        </div>
                        <div class="info-item">
                            <label>Amount</label>
                            <span class="value amount">${{ number_format($payout->amount, 2) }}</span>
                        </div>
                        <div class="info-item">
                            <label>Status</label>
                            <span class="value">
                                <span class="status-badge status-{{ $payout->status }}">
                                    {{ ucfirst($payout->status) }}
                                </span>
                            </span>
                        </div>
                        <div class="info-item">
                            <label>Requested Date</label>
                            <span class="value">{{ $payout->requested_at->format('M d, Y H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- User Info -->
                <div class="detail-card">
                    <h2>User Information</h2>
                    <div class="user-info">
                        <div class="user-header">
                            <div class="user-avatar">{{ substr($payout->user->name, 0, 1) }}</div>
                            <div class="user-details">
                                <h3>{{ $payout->user->name }}</h3>
                                <p>{{ $payout->user->email }}</p>
                            </div>
                        </div>
                        <div class="info-grid">
                            <div class="info-item">
                                <label>Account Type</label>
                                <span class="value">{{ ucfirst($payout->user->account_type) }}</span>
                            </div>
                            <div class="info-item">
                                <label>Total Earned</label>
                                <span class="value">${{ number_format($payout->user->earner_balance ?? 0, 2) }}</span>
                            </div>
                            <div class="info-item">
                                <label>Account Status</label>
                                <span class="value">
                                    <span class="status-badge status-{{ $payout->user->is_suspended ? 'suspended' : 'active' }}">
                                        {{ $payout->user->is_suspended ? 'Suspended' : 'Active' }}
                                    </span>
                                </span>
                            </div>
                            <div class="info-item">
                                <label>Payout Method</label>
                                <span class="value">{{ ucfirst(str_replace('_', ' ', $payout->payout_method)) }}</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Payout Method Details -->
                <div class="detail-card">
                    <h2>Payout Destination</h2>
                    <div class="info-grid">
                        @if($payout->payout_method === 'bank_transfer')
                            <div class="info-item">
                                <label>Account Holder</label>
                                <span class="value">{{ $payout->account_holder_name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <label>Account Number</label>
                                <span class="value">{{ $payout->account_number ? '****' . substr($payout->account_number, -4) : 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <label>Bank Name</label>
                                <span class="value">{{ $payout->bank_name ?? 'N/A' }}</span>
                            </div>
                            <div class="info-item">
                                <label>Routing Number</label>
                                <span class="value">{{ $payout->routing_number ?? 'N/A' }}</span>
                            </div>
                        @elseif($payout->payout_method === 'paypal')
                            <div class="info-item">
                                <label>PayPal Email</label>
                                <span class="value">{{ $payout->paypal_email ?? 'N/A' }}</span>
                            </div>
                        @else
                            <div class="info-item">
                                <label>Wallet Address</label>
                                <span class="value">{{ $payout->wallet_address ?? 'Internal Wallet' }}</span>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Earning History -->
                <div class="detail-card">
                    <h2>Recent Verified Submissions</h2>
                    @if($recentSubmissions->count() > 0)
                        <div class="submissions-table-wrapper">
                            <table class="submissions-history">
                                <thead>
                                    <tr>
                                        <th>Task</th>
                                        <th>Amount</th>
                                        <th>Verified Date</th>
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
                                            <td>{{ $submission->verified_at->format('M d, Y') }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="empty-state-mini">No recent verified submissions</div>
                    @endif
                </div>

                <!-- Status History -->
                @if($payout->status !== 'pending')
                    <div class="detail-card">
                        <h2>Status History</h2>
                        <div class="status-timeline">
                            <div class="timeline-item">
                                <div class="timeline-marker status-{{ $payout->status }}"></div>
                                <div class="timeline-content">
                                    <div class="timeline-title">
                                        {{ ucfirst($payout->status) }}
                                        @if($payout->status === 'processed')
                                            - {{ $payout->processed_at->format('M d, Y H:i') }}
                                        @else
                                            - {{ $payout->rejected_at->format('M d, Y H:i') }}
                                        @endif
                                    </div>
                                    @if($payout->status === 'processed')
                                        <p>Transaction ID: {{ $payout->transaction_id ?? 'N/A' }}</p>
                                    @else
                                        <p>Reason: {{ $payout->rejection_reason ?? 'No reason provided' }}</p>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Action Forms (for pending only) -->
                @if($payout->status === 'pending')
                    <div class="actions-section">
                        <div class="action-card approve-card">
                            <h3>✅ Process Payout</h3>
                            <form method="POST" action="{{ route('admin.process-payout', $payout->id) }}" class="action-form">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label>Transaction ID</label>
                                    <input type="text" name="transaction_id" placeholder="Enter transaction/reference ID" value="{{ old('transaction_id') }}" required>
                                    @error('transaction_id')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-group">
                                    <label>Processing Notes (Optional)</label>
                                    <textarea name="notes" placeholder="Add any processing notes..."></textarea>
                                </div>

                                <button type="submit" class="btn-approve">Process Payout</button>
                            </form>
                        </div>

                        <div class="action-card reject-card">
                            <h3>❌ Reject Payout</h3>
                            <form method="POST" action="{{ route('admin.reject-payout', $payout->id) }}" class="action-form">
                                @csrf
                                @method('PUT')
                                
                                <div class="form-group">
                                    <label>Rejection Reason</label>
                                    <textarea name="rejection_reason" placeholder="Explain why this payout is being rejected..." required></textarea>
                                    @error('rejection_reason')
                                        <span class="error-message">{{ $message }}</span>
                                    @enderror
                                </div>

                                <small class="info-text">
                                    💡 The amount (${!! number_format($payout->amount, 2) !!}) will be refunded to the user's balance when rejected.
                                </small>

                                <button type="submit" class="btn-reject">Reject Payout</button>
                            </form>
                        </div>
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

.admin-payout-detail-container {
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

.info-item .value.amount {
    font-size: 1.3rem;
    color: #8b5cf6;
    font-weight: 700;
}

/* Status Badge */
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

.status-processed {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.status-failed {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

.status-rejected {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

.status-active {
    background: rgba(34, 197, 94, 0.2);
    color: #4ade80;
}

.status-suspended {
    background: rgba(239, 68, 68, 0.2);
    color: #f87171;
}

/* User Info */
.user-info {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.user-header {
    display: flex;
    align-items: center;
    gap: 1.5rem;
    padding-bottom: 1rem;
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.user-avatar {
    width: 60px;
    height: 60px;
    background: linear-gradient(135deg, #3b82f6 0%, #8b5cf6 100%);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: 700;
    font-size: 1.5rem;
}

.user-details h3 {
    color: #f1f5f9;
    margin-bottom: 0.25rem;
}

.user-details p {
    color: #94a3b8;
    font-size: 0.9rem;
}

/* Submissions Table */
.submissions-table-wrapper {
    overflow-x: auto;
}

.submissions-history {
    width: 100%;
    border-collapse: collapse;
}

.submissions-history thead {
    background: rgba(15, 23, 42, 0.5);
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.submissions-history th {
    padding: 0.75rem;
    text-align: left;
    color: #cbd5e1;
    font-weight: 600;
    font-size: 0.8rem;
}

.submissions-history tbody tr {
    border-bottom: 1px solid rgba(148, 163, 184, 0.1);
    transition: background 0.3s;
}

.submissions-history tbody tr:hover {
    background: rgba(59, 130, 246, 0.1);
}

.submissions-history td {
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

/* Status Timeline */
.status-timeline {
    padding: 1rem;
}

.timeline-item {
    display: flex;
    gap: 1.5rem;
}

.timeline-marker {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    margin-top: 0.25rem;
    flex-shrink: 0;
}

.timeline-marker.status-processed {
    background: #4ade80;
}

.timeline-marker.status-rejected {
    background: #f87171;
}

.timeline-content {
    flex: 1;
}

.timeline-title {
    color: #f1f5f9;
    font-weight: 600;
    margin-bottom: 0.25rem;
}

.timeline-content p {
    color: #94a3b8;
    font-size: 0.9rem;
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
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
}

.approve-card h3 {
    color: #4ade80;
}

.reject-card h3 {
    color: #f87171;
}

.action-form {
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: #cbd5e1;
    font-weight: 600;
}

.form-group input,
.form-group textarea {
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
    font-family: inherit;
}

.form-group input:focus,
.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-group textarea {
    resize: vertical;
    min-height: 100px;
}

.error-message {
    color: #f87171;
    font-size: 0.85rem;
}

.info-text {
    color: #94a3b8;
    font-size: 0.85rem;
    display: block;
    padding: 0.75rem;
    background: rgba(59, 130, 246, 0.1);
    border-radius: 6px;
    border-left: 3px solid #3b82f6;
}

.btn-approve,
.btn-reject {
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: 0.5rem;
}

.btn-approve {
    background: linear-gradient(135deg, #22c55e 0%, #16a34a 100%);
    color: white;
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(34, 197, 94, 0.4);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
    color: white;
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Responsive */
@media (max-width: 768px) {
    .admin-sidebar {
        display: none;
    }

    .admin-content {
        margin-left: 0;
    }

    .actions-section {
        grid-template-columns: 1fr;
    }

    .header-top {
        flex-direction: column;
        align-items: flex-start;
    }

    .navbar-left {
        gap: 1rem;
    }

    .navbar-right {
        gap: 1rem;
    }

    .detail-card {
        padding: 1rem;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }
}
</style>
@endsection
