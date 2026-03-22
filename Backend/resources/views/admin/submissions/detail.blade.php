@extends('layouts.app')

@section('content')
<div class="submission-detail-container">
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

    <div class="detail-wrapper">
        <a href="{{ route('admin.submissions') }}" class="btn-back">← Back to Submissions</a>

        <div class="detail-content">
            <!-- Task & Submission Info -->
            <div class="info-card">
                <div class="card-header">
                    <div>
                        <h1>{{ $submission->task->title }}</h1>
                        <p class="subtitle">{{ $submission->task->category }}</p>
                    </div>
                    <div class="header-right">
                        <span class="badge badge-{{ $submission->task->task_type }}">
                            {{ ucfirst(str_replace('_', ' ', $submission->task->task_type)) }}
                        </span>
                        <span class="status-badge status-{{ $submission->status }}">
                            {{ ucfirst($submission->status) }}
                        </span>
                    </div>
                </div>

                <div class="info-grid">
                    <div class="info-item">
                        <label>Earner</label>
                        <div class="value">{{ $submission->user->name }}</div>
                        <div class="meta">{{ $submission->user->email }}</div>
                    </div>
                    <div class="info-item">
                        <label>Amount</label>
                        <div class="value amount">${{ number_format($submission->amount_earned, 2) }}</div>
                    </div>
                    <div class="info-item">
                        <label>Submitted</label>
                        <div class="value">{{ $submission->created_at->format('M d, Y H:i') }}</div>
                    </div>
                    <div class="info-item">
                        <label>Business Owner</label>
                        <div class="value">{{ $submission->task->user->name }}</div>
                        <div class="meta">{{ $submission->task->user->email }}</div>
                    </div>
                </div>
            </div>

            <!-- Task Requirements -->
            <div class="info-card">
                <div class="card-title">📋 Task Requirements</div>
                <ul class="requirements-list">
                    @foreach($requirements as $req)
                        <li>{{ $req }}</li>
                    @endforeach
                </ul>
            </div>

            <!-- Submission Evidence -->
            <div class="info-card">
                <div class="card-title">📸 Submission Evidence</div>
                
                @if($submission->task->task_type === 'app_download')
                    <div class="evidence-section">
                        <div class="evidence-item">
                            <h4>App Store Screenshot</h4>
                            @if($submission->app_screenshot)
                                <img src="{{ asset('storage/' . $submission->app_screenshot) }}" alt="App Store" class="evidence-image">
                            @else
                                <p class="no-data">No screenshot provided</p>
                            @endif
                        </div>
                        <div class="evidence-item">
                            <h4>Installed App Screenshot</h4>
                            @if($submission->installed_screenshot)
                                <img src="{{ asset('storage/' . $submission->installed_screenshot) }}" alt="Installed App" class="evidence-image">
                            @else
                                <p class="no-data">No screenshot provided</p>
                            @endif
                        </div>
                    </div>

                @elseif($submission->task->task_type === 'website_visit')
                    <div class="evidence-section">
                        <div class="evidence-item">
                            <h4>Website URL</h4>
                            <p><a href="{{ $submission->website_url }}" target="_blank" class="link">{{ $submission->website_url }}</a></p>
                        </div>
                        <div class="evidence-item">
                            <h4>Screenshot</h4>
                            @if($submission->website_screenshot)
                                <img src="{{ asset('storage/' . $submission->website_screenshot) }}" alt="Website" class="evidence-image">
                            @else
                                <p class="no-data">No screenshot provided</p>
                            @endif
                        </div>
                    </div>

                @elseif($submission->task->task_type === 'survey')
                    <div class="evidence-section">
                        <div class="evidence-item">
                            <h4>Survey Responses</h4>
                            <p class="response-text">{{ $submission->survey_response }}</p>
                        </div>
                        <div class="evidence-item">
                            <h4>Completion Screenshot</h4>
                            @if($submission->survey_screenshot)
                                <img src="{{ asset('storage/' . $submission->survey_screenshot) }}" alt="Survey" class="evidence-image">
                            @else
                                <p class="no-data">No screenshot provided</p>
                            @endif
                        </div>
                    </div>

                @elseif($submission->task->task_type === 'registration')
                    <div class="evidence-section">
                        <div class="evidence-item">
                            <h4>Email Address</h4>
                            <p>{{ $submission->registration_email }}</p>
                        </div>
                        <div class="evidence-item">
                            <h4>Registration Screenshot</h4>
                            @if($submission->registration_screenshot)
                                <img src="{{ asset('storage/' . $submission->registration_screenshot) }}" alt="Registration" class="evidence-image">
                            @else
                                <p class="no-data">No screenshot provided</p>
                            @endif
                        </div>
                    </div>

                @elseif($submission->task->task_type === 'custom')
                    <div class="evidence-section">
                        <div class="evidence-item">
                            <h4>Response</h4>
                            <p class="response-text">{{ $submission->custom_response }}</p>
                        </div>
                        @if($submission->custom_file)
                            <div class="evidence-item">
                                <h4>Supporting File</h4>
                                <a href="{{ asset('storage/' . $submission->custom_file) }}" class="link" target="_blank">📄 Download File</a>
                            </div>
                        @endif
                    </div>
                @endif

                @if($submission->notes)
                    <div class="evidence-item">
                        <h4>Additional Notes</h4>
                        <p class="response-text">{{ $submission->notes }}</p>
                    </div>
                @endif
            </div>

            <!-- Action Buttons -->
            @if($submission->status === 'pending')
                <div class="action-cards">
                    <!-- Approve Form -->
                    <form method="POST" action="{{ route('admin.approve-submission', $submission->id) }}" class="action-form approve-form">
                        @csrf
                        <div class="form-group">
                            <label>Verification Notes (Optional)</label>
                            <textarea name="verification_notes" placeholder="Add any verification notes..." rows="3"></textarea>
                        </div>
                        <button type="submit" class="btn-approve">✓ Approve Submission</button>
                    </form>

                    <!-- Reject Form -->
                    <form method="POST" action="{{ route('admin.reject-submission', $submission->id) }}" class="action-form reject-form">
                        @csrf
                        <div class="form-group">
                            <label>Rejection Reason *</label>
                            <textarea name="rejection_reason" placeholder="Explain why this submission is rejected..." rows="3" required></textarea>
                        </div>
                        <button type="submit" class="btn-reject">✗ Reject Submission</button>
                    </form>
                </div>
            @else
                <div class="info-card status-info">
                    <div class="card-title">Status Info</div>
                    <div class="info-grid">
                        <div class="info-item">
                            <label>Current Status</label>
                            <div class="value">{{ ucfirst($submission->status) }}</div>
                        </div>
                        @if($submission->verified_at)
                            <div class="info-item">
                                <label>Verified At</label>
                                <div class="value">{{ $submission->verified_at->format('M d, Y H:i') }}</div>
                            </div>
                        @endif
                        @if($submission->rejected_at)
                            <div class="info-item">
                                <label>Rejected At</label>
                                <div class="value">{{ $submission->rejected_at->format('M d, Y H:i') }}</div>
                            </div>
                        @endif
                        @if($submission->verification_notes)
                            <div class="info-item full">
                                <label>Verification Notes</label>
                                <p>{{ $submission->verification_notes }}</p>
                            </div>
                        @endif
                        @if($submission->rejection_reason)
                            <div class="info-item full">
                                <label>Rejection Reason</label>
                                <p>{{ $submission->rejection_reason }}</p>
                            </div>
                        @endif
                    </div>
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

.submission-detail-container {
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

.detail-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    padding: 2rem;
    width: 100%;
}

.btn-back {
    display: inline-block;
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    margin-bottom: 2rem;
    transition: all 0.3s;
}

.btn-back:hover {
    background: rgba(148, 163, 184, 0.3);
    transform: translateY(-2px);
}

.detail-content {
    display: flex;
    flex-direction: column;
    gap: 2rem;
}

/* Cards */
.info-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
}

.card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    margin-bottom: 2rem;
    padding-bottom: 1.5rem;
    border-bottom: 2px solid rgba(148, 163, 184, 0.2);
}

.card-header h1 {
    font-size: 1.75rem;
    margin-bottom: 0.5rem;
}

.subtitle {
    color: #94a3b8;
    font-size: 0.9rem;
}

.header-right {
    display: flex;
    gap: 1rem;
    align-items: center;
}

.card-title {
    font-size: 1.25rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

/* Grid */
.info-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 1.5rem;
}

.info-item {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.info-item.full {
    grid-column: 1 / -1;
}

.info-item label {
    color: #94a3b8;
    font-size: 0.85rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    font-weight: 600;
}

.info-item .value {
    color: #f1f5f9;
    font-weight: 600;
}

.info-item .amount {
    font-size: 1.5rem;
    color: #10b981;
}

.info-item .meta {
    color: #94a3b8;
    font-size: 0.9rem;
}

/* Requirements */
.requirements-list {
    list-style: none;
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.requirements-list li {
    color: #cbd5e1;
    padding-left: 1.5rem;
    position: relative;
}

.requirements-list li:before {
    content: '✓';
    position: absolute;
    left: 0;
    color: #10b981;
    font-weight: bold;
}

/* Evidence */
.evidence-section {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.evidence-item {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
}

.evidence-item h4 {
    color: #f1f5f9;
    font-weight: 600;
}

.evidence-image {
    width: 100%;
    max-height: 400px;
    border-radius: 8px;
    border: 1px solid rgba(148, 163, 184, 0.2);
    object-fit: cover;
}

.response-text {
    color: #cbd5e1;
    line-height: 1.6;
    background: rgba(15, 23, 42, 0.5);
    padding: 1rem;
    border-radius: 6px;
}

.link {
    color: #60a5fa;
    text-decoration: none;
    font-weight: 500;
}

.link:hover {
    text-decoration: underline;
}

.no-data {
    color: #94a3b8;
    font-style: italic;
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

/* Action Cards */
.action-cards {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 2rem;
}

.action-form {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
}

.approve-form {
    border-top: 3px solid #10b981;
}

.reject-form {
    border-top: 3px solid #ef4444;
}

.form-group {
    margin-bottom: 1.5rem;
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-group label {
    color: #cbd5e1;
    font-weight: 600;
}

.form-group textarea {
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
    font-family: inherit;
    resize: vertical;
}

.form-group textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.btn-approve,
.btn-reject {
    width: 100%;
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    color: white;
}

.btn-approve {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
}

.btn-approve:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.btn-reject {
    background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%);
}

.btn-reject:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(239, 68, 68, 0.4);
}

/* Status Info */
.status-info {
    background: rgba(34, 197, 94, 0.05);
    border: 1px solid rgba(34, 197, 94, 0.2);
}

/* Responsive */
@media (max-width: 768px) {
    .detail-wrapper {
        padding: 1rem;
    }

    .card-header {
        flex-direction: column;
    }

    .header-right {
        margin-top: 1rem;
    }

    .info-grid {
        grid-template-columns: 1fr;
    }

    .action-cards {
        grid-template-columns: 1fr;
    }

    .evidence-section {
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
