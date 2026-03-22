@extends('layouts.app')

@section('content')
<div class="earner-task-detail-container">
    <!-- Navigation Header -->
    <nav class="navbar">
        <a href="/" class="logo">
            <div class="logo-mark">S</div>
            <span class="logo-text">SENETEL</span>
        </a>
        <div class="nav-right">
            <span class="user-name">{{ auth()->user()->name }}</span>
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">Logout</button>
            </form>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="detail-wrapper">
        <a href="{{ route('earner.tasks') }}" class="btn-back">← Back to Tasks</a>

        <div class="detail-content">
            <!-- Task Information -->
            <div class="task-detail-card">
                <div class="detail-header">
                    <div class="detail-title-section">
                        <h1 class="detail-title">{{ $task->title }}</h1>
                        <span class="task-type-badge badge-{{ $task->task_type }}">
                            {{ ucfirst(str_replace('_', ' ', $task->task_type)) }}
                        </span>
                    </div>
                    <div class="detail-amount">
                        <div class="amount-label">Payment</div>
                        <div class="amount-value">${{ number_format($task->amount_per_completion, 2) }}</div>
                    </div>
                </div>

                <div class="detail-meta-grid">
                    <div class="meta-item">
                        <div class="meta-label">Category</div>
                        <div class="meta-value">{{ $task->category }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Spots Available</div>
                        <div class="meta-value">{{ $task->remaining_spots }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Posted By</div>
                        <div class="meta-value">{{ $task->user->name }}</div>
                    </div>
                    <div class="meta-item">
                        <div class="meta-label">Deadline</div>
                        <div class="meta-value">{{ $task->deadline ? $task->deadline->format('M d, Y') : 'No deadline' }}</div>
                    </div>
                </div>

                <div class="detail-section">
                    <h2 class="section-title">📝 Description</h2>
                    <p class="section-content">{{ $task->description }}</p>
                </div>

                <div class="detail-section">
                    <h2 class="section-title">✅ Requirements</h2>
                    <ul class="requirements-detailed">
                        @php
                            $requirements = json_decode($task->requirements, true) ?? [];
                        @endphp
                        @forelse($requirements as $req)
                            <li>{{ $req }}</li>
                        @empty
                            <li>No specific requirements listed</li>
                        @endforelse
                    </ul>
                </div>

                @if($task->instructions)
                    <div class="detail-section">
                        <h2 class="section-title">📋 Instructions</h2>
                        <p class="section-content">{{ $task->instructions }}</p>
                    </div>
                @endif
            </div>

            <!-- Submission Form -->
            @if(!$userSubmitted)
                <div class="submission-card">
                    <h2 class="submission-title">Submit Your Work</h2>
                    
                    <form method="POST" action="{{ route('earner.submit-task', $task->id) }}" enctype="multipart/form-data" class="submission-form">
                        @csrf

                        @if($task->task_type === 'app_download')
                            <!-- App Download Form -->
                            <div class="form-group">
                                <label class="form-label">App Store Screenshot</label>
                                <input type="file" name="app_screenshot" accept="image/*" class="form-input" required>
                                <small class="form-help">Screenshot showing the app in your app store</small>
                                @error('app_screenshot')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Installed App Screenshot</label>
                                <input type="file" name="installed_screenshot" accept="image/*" class="form-input" required>
                                <small class="form-help">Screenshot showing the app installed on your device</small>
                                @error('installed_screenshot')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                        @elseif($task->task_type === 'website_visit')
                            <!-- Website Visit Form -->
                            <div class="form-group">
                                <label class="form-label">Website URL Visited</label>
                                <input type="url" name="website_url" placeholder="https://example.com" class="form-input" required>
                                @error('website_url')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Website Screenshot</label>
                                <input type="file" name="website_screenshot" accept="image/*" class="form-input" required>
                                <small class="form-help">Screenshot proving you visited the website</small>
                                @error('website_screenshot')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                        @elseif($task->task_type === 'survey')
                            <!-- Survey Form -->
                            <div class="form-group">
                                <label class="form-label">Survey Responses</label>
                                <textarea name="survey_response" class="form-input form-textarea" placeholder="Enter your survey responses..." required></textarea>
                                @error('survey_response')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Survey Completion Screenshot</label>
                                <input type="file" name="survey_screenshot" accept="image/*" class="form-input" required>
                                <small class="form-help">Screenshot showing survey completion</small>
                                @error('survey_screenshot')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                        @elseif($task->task_type === 'registration')
                            <!-- Registration Form -->
                            <div class="form-group">
                                <label class="form-label">Email Address Used</label>
                                <input type="email" name="registration_email" class="form-input" required>
                                @error('registration_email')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Registration Screenshot</label>
                                <input type="file" name="registration_screenshot" accept="image/*" class="form-input" required>
                                <small class="form-help">Screenshot showing successful registration</small>
                                @error('registration_screenshot')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                        @elseif($task->task_type === 'custom')
                            <!-- Custom Task Form -->
                            <div class="form-group">
                                <label class="form-label">Your Response</label>
                                <textarea name="custom_response" class="form-input form-textarea" placeholder="Describe how you completed the task..." required></textarea>
                                @error('custom_response')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Supporting File (Optional)</label>
                                <input type="file" name="custom_file" class="form-input">
                                <small class="form-help">Upload any supporting evidence (PDF, image, etc.)</small>
                                @error('custom_file')
                                    <span class="error-text">{{ $message }}</span>
                                @enderror
                            </div>
                        @endif

                        <div class="form-group">
                            <label class="form-label">Additional Notes (Optional)</label>
                            <textarea name="notes" class="form-input form-textarea" placeholder="Any additional information..." rows="3"></textarea>
                            @error('notes')
                                <span class="error-text">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-actions">
                            <button type="submit" class="btn-submit">Submit Task ✓</button>
                            <a href="{{ route('earner.tasks') }}" class="btn-cancel">Cancel</a>
                        </div>
                    </form>
                </div>
            @else
                <div class="already-submitted">
                    <div class="submitted-icon">✓</div>
                    <h3>Already Submitted</h3>
                    <p>You have already submitted this task. You can only submit once per task.</p>
                    <a href="{{ route('earner.submissions') }}" class="btn-view-submissions">View Your Submissions</a>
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

.navbar {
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

.nav-right {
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

.earner-task-detail-container {
    padding: 2rem;
}

.detail-wrapper {
    max-width: 900px;
    margin: 0 auto;
}

.btn-back {
    display: inline-block;
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
    margin-bottom: 2rem;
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

.task-detail-card,
.submission-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
}

.detail-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 2rem;
    margin-bottom: 2rem;
    padding-bottom: 2rem;
    border-bottom: 2px solid rgba(148, 163, 184, 0.2);
}

.detail-title-section {
    flex: 1;
}

.detail-title {
    font-size: 2rem;
    margin-bottom: 1rem;
    color: #f1f5f9;
}

.task-type-badge {
    display: inline-block;
    padding: 0.35rem 0.75rem;
    border-radius: 20px;
    font-size: 0.75rem;
    font-weight: 600;
    text-transform: uppercase;
    letter-spacing: 0.5px;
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

.detail-amount {
    text-align: right;
    min-width: 150px;
}

.amount-label {
    color: #94a3b8;
    font-size: 0.9rem;
    margin-bottom: 0.5rem;
}

.amount-value {
    font-size: 2.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.detail-meta-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
    padding: 1.5rem;
    background: rgba(15, 23, 42, 0.5);
    border-radius: 8px;
}

.meta-item {
    display: flex;
    flex-direction: column;
}

.meta-label {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
    text-transform: uppercase;
    letter-spacing: 0.5px;
}

.meta-value {
    color: #f1f5f9;
    font-weight: 600;
}

.detail-section {
    margin-bottom: 2rem;
}

.section-title {
    font-size: 1.25rem;
    margin-bottom: 1rem;
    color: #f1f5f9;
}

.section-content {
    color: #cbd5e1;
    line-height: 1.8;
}

.requirements-detailed {
    list-style: none;
    color: #cbd5e1;
    line-height: 2;
}

.requirements-detailed li {
    margin-left: 1.5rem;
    padding: 0.5rem 0;
}

.requirements-detailed li:before {
    content: "✓ ";
    margin-left: -1.5rem;
    margin-right: 0.75rem;
    color: #10b981;
    font-weight: bold;
}

/* Submission Form */
.submission-card {
    border: 2px solid rgba(59, 130, 246, 0.3);
}

.submission-title {
    font-size: 1.5rem;
    margin-bottom: 1.5rem;
    color: #f1f5f9;
}

.submission-form {
    display: flex;
    flex-direction: column;
    gap: 1.5rem;
}

.form-group {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.form-label {
    font-weight: 600;
    color: #cbd5e1;
}

.form-input,
.form-textarea {
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
    font-family: inherit;
    font-size: 1rem;
    transition: all 0.3s;
}

.form-input:focus,
.form-textarea:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.form-textarea {
    resize: vertical;
    min-height: 100px;
}

.form-help {
    font-size: 0.85rem;
    color: #94a3b8;
}

.error-text {
    color: #f87171;
    font-size: 0.85rem;
}

.form-actions {
    display: flex;
    gap: 1rem;
    margin-top: 1rem;
}

.btn-submit,
.btn-cancel {
    flex: 1;
    padding: 1rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    text-align: center;
    display: block;
}

.btn-submit {
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    color: white;
}

.btn-submit:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
}

.btn-cancel {
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
}

.btn-cancel:hover {
    background: rgba(148, 163, 184, 0.3);
}

/* Already Submitted */
.already-submitted {
    background: rgba(34, 197, 94, 0.1);
    border: 2px solid rgba(34, 197, 94, 0.3);
    border-radius: 12px;
    padding: 3rem 2rem;
    text-align: center;
}

.submitted-icon {
    font-size: 3rem;
    margin-bottom: 1rem;
    color: #10b981;
}

.already-submitted h3 {
    color: #f1f5f9;
    margin-bottom: 0.5rem;
}

.already-submitted p {
    color: #cbd5e1;
    margin-bottom: 1.5rem;
}

.btn-view-submissions {
    display: inline-block;
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    padding: 0.75rem 1.5rem;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
}

.btn-view-submissions:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

@media (max-width: 768px) {
    .detail-header {
        flex-direction: column;
    }

    .detail-amount {
        width: 100%;
        text-align: left;
    }

    .detail-meta-grid {
        grid-template-columns: 1fr;
    }

    .detail-title {
        font-size: 1.5rem;
    }

    .amount-value {
        font-size: 2rem;
    }

    .form-actions {
        flex-direction: column;
    }

    .btn-submit,
    .btn-cancel {
        width: 100%;
    }
}
</style>
@endsection
