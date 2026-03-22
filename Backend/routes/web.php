<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReferralController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\AdminSubmissionController;
use App\Http\Controllers\AdminFraudController;
use App\Http\Controllers\EarnerDashboardController;
use App\Http\Controllers\BusinessDashboardController;

// Authentication routes
require __DIR__.'/auth.php';

Route::get('/ref/{code}', [ReferralController::class, 'registerReferral'])
     ->name('referral.register');

Route::get('/', function () {
    return view('welcome');
});

// Referral Intelligence Platform
Route::get('/platform', function () {
    return view('referral-intelligence');
})->name('platform');

// Protected routes
Route::middleware('auth')->group(function () {
    // Earner Dashboard
    Route::get('/earner/dashboard', [EarnerDashboardController::class, 'index'])->name('earner.dashboard');
    Route::get('/earner/tasks', [EarnerDashboardController::class, 'availableTasks'])->name('earner.tasks');
    Route::get('/earner/tasks/{id}', [EarnerDashboardController::class, 'taskDetail'])->name('earner.task-detail');
    Route::post('/earner/tasks/{taskId}/submit', [EarnerDashboardController::class, 'submitTask'])->name('earner.submit-task');
    Route::get('/earner/submissions', [EarnerDashboardController::class, 'submissions'])->name('earner.submissions');
    Route::get('/earner/submissions/{id}', [EarnerDashboardController::class, 'submissionDetail'])->name('earner.submission-detail');
    Route::get('/earner/balance', [EarnerDashboardController::class, 'balance'])->name('earner.balance');
    Route::post('/earner/cashout', [EarnerDashboardController::class, 'requestCashout'])->name('earner.cashout');
    Route::get('/earner/referrals', [EarnerDashboardController::class, 'referrals'])->name('earner.referrals');
    
    // Business Dashboard
    Route::get('/business/dashboard', [BusinessDashboardController::class, 'index'])->name('business.dashboard');
    Route::get('/business/wallet', [BusinessDashboardController::class, 'wallet'])->name('business.wallet');
    Route::post('/business/add-funds', [BusinessDashboardController::class, 'addFunds'])->name('business.addFunds');
    Route::get('/business/tasks', [BusinessDashboardController::class, 'tasks'])->name('business.tasks');
    Route::get('/business/tasks/create', [BusinessDashboardController::class, 'createTask'])->name('business.createTask');
    Route::post('/business/tasks', [BusinessDashboardController::class, 'storeTask'])->name('business.storeTask');
    Route::get('/business/tasks/{task}', [BusinessDashboardController::class, 'showTask'])->name('business.showTask');
    Route::post('/business/tasks/{task}/pause', [BusinessDashboardController::class, 'pauseTask'])->name('business.pauseTask');
    Route::post('/business/tasks/{task}/resume', [BusinessDashboardController::class, 'resumeTask'])->name('business.resumeTask');
    
    // Note: Only 3 dashboards exist - Earner, Business, and Admin
});

// Admin routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminSubmissionController::class, 'dashboard'])->name('dashboard');
    
    // Submissions management
    Route::get('/submissions', [AdminSubmissionController::class, 'submissions'])->name('submissions');
    Route::get('/submissions/{id}', [AdminSubmissionController::class, 'submissionDetail'])->name('submission-detail');
    Route::put('/submissions/{id}/approve', [AdminSubmissionController::class, 'approveSubmission'])->name('approve-submission');
    Route::put('/submissions/{id}/reject', [AdminSubmissionController::class, 'rejectSubmission'])->name('reject-submission');
    
    // Payouts management
    Route::get('/payouts', [AdminSubmissionController::class, 'payouts'])->name('payouts');
    Route::get('/payouts/{id}', [AdminSubmissionController::class, 'payoutDetail'])->name('payout-detail');
    Route::put('/payouts/{id}/process', [AdminSubmissionController::class, 'processPayout'])->name('process-payout');
    Route::put('/payouts/{id}/reject', [AdminSubmissionController::class, 'rejectPayout'])->name('reject-payout');
    
    // Users management
    Route::get('/users', [AdminSubmissionController::class, 'users'])->name('users');
    Route::get('/users/{id}', [AdminSubmissionController::class, 'userDetail'])->name('user-detail');
    Route::put('/users/{id}/suspend', [AdminSubmissionController::class, 'suspendUser'])->name('suspend-user');
    Route::put('/users/{id}/unsuspend', [AdminSubmissionController::class, 'unsuspendUser'])->name('unsuspend-user');
    
    // Analytics
    Route::get('/analytics', [AdminSubmissionController::class, 'analytics'])->name('analytics');
    
    // Fraud Detection & Anti-Sybil System
    Route::get('/fraud', [AdminFraudController::class, 'index'])->name('fraud.index');
    Route::get('/fraud/suspicious-users', [AdminFraudController::class, 'suspiciousUsers'])->name('fraud.suspicious-users');
    Route::get('/fraud/users/{user}', [AdminFraudController::class, 'showUser'])->name('fraud.show-user');
    Route::post('/fraud/users/{user}/recalculate', [AdminFraudController::class, 'recalculateScore'])->name('fraud.recalculate-score');
    Route::post('/fraud/users/{user}/whitelist', [AdminFraudController::class, 'whitelistUser'])->name('fraud.whitelist-user');
    Route::post('/fraud/users/{user}/block', [AdminFraudController::class, 'blockUser'])->name('fraud.block-user');
    Route::put('/fraud/flags/{flag}/resolve', [AdminFraudController::class, 'resolveFlag'])->name('fraud.resolve-flag');
    Route::put('/fraud/flags/{flag}/false-positive', [AdminFraudController::class, 'markFalsePositive'])->name('fraud.false-positive-flag');
    Route::get('/fraud/flags', [AdminFraudController::class, 'fraudFlags'])->name('fraud.flags');
    Route::get('/fraud/flags/{flag}', [AdminFraudController::class, 'showFlag'])->name('fraud.show-flag');
    Route::get('/fraud/device-analysis', [AdminFraudController::class, 'deviceAnalysis'])->name('fraud.device-analysis');
    Route::get('/fraud/ip-analysis', [AdminFraudController::class, 'ipAnalysis'])->name('fraud.ip-analysis');
    Route::post('/fraud/bulk-recalculate', [AdminFraudController::class, 'bulkRecalculate'])->name('fraud.bulk-recalculate');
});

