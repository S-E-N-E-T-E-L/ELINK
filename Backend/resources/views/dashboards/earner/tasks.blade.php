@extends('layouts.app')

@section('content')
<div class="earner-tasks-container">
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
    <div class="tasks-wrapper">
        <!-- Sidebar Filters -->
        <div class="filters-sidebar">
            <h3 class="filter-title">🔍 Filters</h3>
            
            <form method="GET" action="{{ route('earner.tasks') }}" class="filters-form">
                <!-- Task Type Filter -->
                <div class="filter-group">
                    <label class="filter-label">Task Type</label>
                    <div class="filter-options">
                        @foreach($taskTypes as $type)
                            <label class="checkbox-label">
                                <input type="checkbox" name="type[]" value="{{ $type }}" 
                                    {{ in_array($type, $filters['type'] ?? []) ? 'checked' : '' }}>
                                <span>{{ ucfirst(str_replace('_', ' ', $type)) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- Category Filter -->
                <div class="filter-group">
                    <label class="filter-label">Category</label>
                    <select name="category" class="filter-select">
                        <option value="">All Categories</option>
                        @foreach($categories as $category)
                            <option value="{{ $category }}" 
                                {{ ($filters['category'] ?? '') === $category ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Amount Range Filter -->
                <div class="filter-group">
                    <label class="filter-label">Amount Range</label>
                    <div class="amount-inputs">
                        <input type="number" name="min_amount" placeholder="Min" 
                            value="{{ $filters['min_amount'] ?? '' }}" class="amount-input" step="0.01">
                        <span class="amount-separator">-</span>
                        <input type="number" name="max_amount" placeholder="Max" 
                            value="{{ $filters['max_amount'] ?? '' }}" class="amount-input" step="0.01">
                    </div>
                </div>

                <!-- Sort Filter -->
                <div class="filter-group">
                    <label class="filter-label">Sort By</label>
                    <select name="sort" class="filter-select">
                        <option value="latest" {{ ($filters['sort'] ?? '') === 'latest' ? 'selected' : '' }}>Latest</option>
                        <option value="highest_pay" {{ ($filters['sort'] ?? '') === 'highest_pay' ? 'selected' : '' }}>Highest Pay</option>
                        <option value="lowest_pay" {{ ($filters['sort'] ?? '') === 'lowest_pay' ? 'selected' : '' }}>Lowest Pay</option>
                        <option value="most_urgent" {{ ($filters['sort'] ?? '') === 'most_urgent' ? 'selected' : '' }}>Most Urgent</option>
                    </select>
                </div>

                <!-- Search -->
                <div class="filter-group">
                    <label class="filter-label">Search</label>
                    <input type="text" name="search" placeholder="Task name..." 
                        value="{{ $filters['search'] ?? '' }}" class="filter-input">
                </div>

                <!-- Buttons -->
                <div class="filter-buttons">
                    <button type="submit" class="btn-filter-apply">Apply Filters</button>
                    <a href="{{ route('earner.tasks') }}" class="btn-filter-reset">Reset</a>
                </div>
            </form>
        </div>

        <!-- Tasks Grid -->
        <div class="tasks-content">
            <div class="tasks-header">
                <h2>📋 Available Tasks ({{ $tasks->total() }})</h2>
                <a href="{{ route('earner.dashboard') }}" class="btn-back">← Back to Dashboard</a>
            </div>

            @if($tasks->count() > 0)
                <div class="tasks-grid">
                    @foreach($tasks as $task)
                        <div class="task-card">
                            <div class="task-card-header">
                                <div class="task-title-section">
                                    <h3 class="task-title">{{ $task->title }}</h3>
                                    <span class="task-type-badge badge-{{ $task->task_type }}">
                                        {{ ucfirst(str_replace('_', ' ', $task->task_type)) }}
                                    </span>
                                </div>
                                <div class="task-amount">
                                    <span class="currency">$</span>{{ number_format($task->amount_per_completion, 2) }}
                                </div>
                            </div>

                            <p class="task-description">{{ Str::limit($task->description, 150) }}</p>

                            <div class="task-meta">
                                <span class="meta-item">
                                    <i class="icon">📌</i> {{ $task->category }}
                                </span>
                                <span class="meta-item">
                                    <i class="icon">👥</i> {{ $task->remaining_spots }} spots left
                                </span>
                                <span class="meta-item">
                                    <i class="icon">👤</i> {{ $task->user->name }}
                                </span>
                            </div>

                            <div class="task-requirements">
                                <strong class="requirements-title">Requirements:</strong>
                                <ul class="requirements-list">
                                    @php
                                        $requirements = json_decode($task->requirements, true) ?? [];
                                    @endphp
                                    @forelse($requirements as $req)
                                        <li>{{ $req }}</li>
                                    @empty
                                        <li>View details for requirements</li>
                                    @endforelse
                                </ul>
                            </div>

                            @if($task->deadline)
                                <div class="task-deadline">
                                    <i class="icon">⏰</i> Deadline: {{ $task->deadline->format('M d, Y') }}
                                </div>
                            @else
                                <div class="task-deadline">
                                    <i class="icon">⏰</i> No deadline set
                                </div>
                            @endif

                            <a href="{{ route('earner.task-detail', $task->id) }}" class="btn-view-task">
                                View Details & Submit
                            </a>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="pagination-wrapper">
                    {{ $tasks->appends($filters)->links() }}
                </div>
            @else
                <div class="no-tasks">
                    <div class="no-tasks-icon">📭</div>
                    <h3>No tasks available</h3>
                    <p>Try adjusting your filters to see more opportunities</p>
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

.earner-tasks-container {
    padding: 2rem;
}

.tasks-wrapper {
    display: flex;
    gap: 2rem;
    max-width: 1400px;
    margin: 0 auto;
}

/* Filters Sidebar */
.filters-sidebar {
    width: 280px;
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 2rem;
    height: fit-content;
    position: sticky;
    top: 100px;
}

.filter-title {
    margin-bottom: 1.5rem;
    font-size: 1.1rem;
    color: #f1f5f9;
}

.filter-group {
    margin-bottom: 1.5rem;
}

.filter-label {
    display: block;
    font-weight: 600;
    margin-bottom: 0.75rem;
    color: #cbd5e1;
    font-size: 0.9rem;
}

.filter-options {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
}

.checkbox-label {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    cursor: pointer;
    color: #cbd5e1;
    transition: color 0.2s;
}

.checkbox-label input[type="checkbox"] {
    width: 18px;
    height: 18px;
    cursor: pointer;
    accent-color: #3b82f6;
}

.checkbox-label:hover {
    color: #f1f5f9;
}

.filter-select,
.filter-input {
    width: 100%;
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
    font-size: 0.9rem;
    transition: all 0.3s;
}

.filter-select:focus,
.filter-input:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

.amount-inputs {
    display: flex;
    gap: 0.5rem;
    align-items: center;
}

.amount-input {
    flex: 1;
    padding: 0.75rem;
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(148, 163, 184, 0.3);
    border-radius: 6px;
    color: #f1f5f9;
}

.amount-separator {
    color: #64748b;
}

.filter-buttons {
    display: flex;
    gap: 0.75rem;
    margin-top: 1.5rem;
}

.btn-filter-apply,
.btn-filter-reset {
    flex: 1;
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    text-decoration: none;
    text-align: center;
    display: block;
}

.btn-filter-apply {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
}

.btn-filter-apply:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

.btn-filter-reset {
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
}

.btn-filter-reset:hover {
    background: rgba(148, 163, 184, 0.3);
}

/* Tasks Content */
.tasks-content {
    flex: 1;
}

.tasks-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 2rem;
    padding-bottom: 1rem;
    border-bottom: 2px solid rgba(148, 163, 184, 0.2);
}

.tasks-header h2 {
    font-size: 1.75rem;
    color: #f1f5f9;
}

.btn-back {
    background: rgba(148, 163, 184, 0.2);
    color: #cbd5e1;
    padding: 0.75rem 1.5rem;
    border: none;
    border-radius: 6px;
    cursor: pointer;
    text-decoration: none;
    font-weight: 500;
    transition: all 0.3s;
}

.btn-back:hover {
    background: rgba(148, 163, 184, 0.3);
    transform: translateY(-2px);
}

.tasks-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 1.5rem;
    margin-bottom: 2rem;
}

.task-card {
    background: rgba(30, 41, 59, 0.8);
    backdrop-filter: blur(10px);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
    padding: 1.5rem;
    transition: all 0.3s;
    display: flex;
    flex-direction: column;
    gap: 1rem;
}

.task-card:hover {
    border-color: rgba(59, 130, 246, 0.5);
    box-shadow: 0 8px 16px rgba(59, 130, 246, 0.1);
    transform: translateY(-4px);
}

.task-card-header {
    display: flex;
    justify-content: space-between;
    align-items: flex-start;
    gap: 1rem;
}

.task-title-section {
    flex: 1;
}

.task-title {
    font-size: 1.1rem;
    margin-bottom: 0.5rem;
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

.task-amount {
    text-align: right;
    min-width: fit-content;
}

.currency {
    font-size: 0.9rem;
    color: #94a3b8;
}

.task-amount {
    font-size: 1.5rem;
    font-weight: 700;
    background: linear-gradient(135deg, #10b981 0%, #059669 100%);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.task-description {
    color: #cbd5e1;
    line-height: 1.5;
    font-size: 0.95rem;
}

.task-meta {
    display: flex;
    flex-direction: column;
    gap: 0.5rem;
    padding: 1rem 0;
    border-top: 1px solid rgba(148, 163, 184, 0.2);
    border-bottom: 1px solid rgba(148, 163, 184, 0.2);
}

.meta-item {
    display: flex;
    align-items: center;
    gap: 0.5rem;
    color: #94a3b8;
    font-size: 0.9rem;
}

.icon {
    display: inline-block;
}

.task-requirements {
    background: rgba(15, 23, 42, 0.5);
    padding: 1rem;
    border-radius: 6px;
}

.requirements-title {
    display: block;
    margin-bottom: 0.5rem;
    color: #cbd5e1;
    font-size: 0.9rem;
}

.requirements-list {
    list-style: none;
    color: #94a3b8;
    font-size: 0.85rem;
    line-height: 1.6;
}

.requirements-list li {
    margin-left: 1.5rem;
}

.requirements-list li:before {
    content: "✓ ";
    margin-left: -1.5rem;
    margin-right: 0.5rem;
    color: #10b981;
}

.task-deadline {
    color: #f59e0b;
    font-size: 0.9rem;
    display: flex;
    align-items: center;
    gap: 0.5rem;
}

.btn-view-task {
    background: linear-gradient(135deg, #3b82f6 0%, #2563eb 100%);
    color: white;
    padding: 0.75rem;
    border: none;
    border-radius: 6px;
    text-decoration: none;
    text-align: center;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.3s;
    margin-top: auto;
}

.btn-view-task:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(59, 130, 246, 0.4);
}

/* No Tasks State */
.no-tasks {
    text-align: center;
    padding: 4rem 2rem;
    background: rgba(30, 41, 59, 0.8);
    border: 1px solid rgba(148, 163, 184, 0.2);
    border-radius: 12px;
}

.no-tasks-icon {
    font-size: 4rem;
    margin-bottom: 1rem;
}

.no-tasks h3 {
    color: #f1f5f9;
    margin-bottom: 0.5rem;
}

.no-tasks p {
    color: #94a3b8;
}

/* Pagination */
.pagination-wrapper {
    display: flex;
    justify-content: center;
    margin-top: 2rem;
}

/* Responsive */
@media (max-width: 768px) {
    .tasks-wrapper {
        flex-direction: column;
    }

    .filters-sidebar {
        width: 100%;
        position: relative;
        top: 0;
    }

    .tasks-grid {
        grid-template-columns: 1fr;
    }

    .tasks-header {
        flex-direction: column;
        align-items: flex-start;
        gap: 1rem;
    }

    .btn-back {
        width: 100%;
    }

    .navbar {
        flex-direction: column;
        gap: 1rem;
    }

    .nav-right {
        width: 100%;
        justify-content: space-between;
    }
}
</style>
@endsection
