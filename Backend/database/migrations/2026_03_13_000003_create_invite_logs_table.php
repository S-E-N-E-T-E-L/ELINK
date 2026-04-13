<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invite_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('referrer_id')->constrained('users')->onDelete('cascade');
            $table->foreignId('referred_id')->nullable()->constrained('users')->onDelete('set null');
            
            // Invite details
            $table->string('invite_code', 8)->nullable();
            $table->timestamp('clicked_at')->nullable();
            $table->timestamp('registered_at')->nullable();
            
            // IP & Device info
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->string('device_fingerprint')->nullable();
            
            // Status
            $table->enum('status', ['pending', 'completed', 'fraud'])->default('pending');
            
            $table->timestamps();
            
            // Indexes for fast queries
            $table->index('referrer_id');
            $table->index('referred_id');
            $table->index('status');
            $table->index('created_at');
            $table->index(['referrer_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invite_logs');
    }
};
