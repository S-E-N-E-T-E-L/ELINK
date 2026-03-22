<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('device_fingerprints', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            
            // Fingerprint data
            $table->string('fingerprint_hash', 64)->unique();
            $table->json('fingerprint_data')->nullable();
            
            // Device info
            $table->string('user_agent')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('device_type')->nullable(); // mobile, desktop, tablet
            $table->string('browser')->nullable();
            $table->string('os')->nullable();
            
            // Usage tracking
            $table->integer('device_count')->default(1); // How many users share this fingerprint
            $table->boolean('is_suspicious')->default(false);
            
            $table->timestamps();
            
            // Indexes
            $table->index('user_id');
            $table->index('fingerprint_hash');
            $table->index('is_suspicious');
            $table->index('device_count');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('device_fingerprints');
    }
};
