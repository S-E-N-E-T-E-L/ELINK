<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_trust_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Trust score (0-100)
            $table->integer('score')->default(50);
            
            // Component scores
            $table->integer('account_age_bonus')->default(0);
            $table->integer('activity_bonus')->default(0);
            $table->integer('invite_velocity_penalty')->default(0);
            $table->integer('cluster_risk_penalty')->default(0);
            $table->integer('sybil_pattern_penalty')->default(0);
            
            // Status
            $table->enum('status', ['trusted', 'normal', 'suspicious', 'high_risk'])->default('normal');
            $table->text('risk_flags')->nullable(); // JSON array
            $table->text('fraud_indicators')->nullable(); // JSON array
            
            // Last calculation
            $table->timestamp('last_calculated_at')->nullable();
            $table->timestamps();
            
            // Indexes for performance
            $table->index('user_id');
            $table->index('score');
            $table->index('status');
            $table->index('last_calculated_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_trust_scores');
    }
};
