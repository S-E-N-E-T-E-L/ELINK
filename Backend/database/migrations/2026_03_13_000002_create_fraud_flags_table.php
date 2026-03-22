<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('fraud_flags', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Flag type
            $table->enum('flag_type', [
                'HIGH_INVITE_VELOCITY',
                'CIRCULAR_REFERRAL',
                'DENSE_CLUSTER',
                'LOW_ACCOUNT_AGE_HIGH_ACTIVITY',
                'SAME_IP_CLUSTER',
                'SAME_DEVICE_FINGERPRINT',
                'LOW_ACTIVITY_HIGH_INVITES',
                'SUSPICIOUS_LOGIN_PATTERN',
                'REWARD_FARMING_ATTEMPT',
                'MULTIPLE_ACCOUNT_DETECTION'
            ]);
            
            // Severity
            $table->enum('severity', ['low', 'medium', 'high', 'critical'])->default('medium');
            
            // Details
            $table->text('description')->nullable();
            $table->json('metadata')->nullable();
            
            // Status
            $table->enum('status', ['active', 'resolved', 'false_positive'])->default('active');
            $table->timestamp('resolved_at')->nullable();
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('flag_type');
            $table->index('severity');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('fraud_flags');
    }
};
