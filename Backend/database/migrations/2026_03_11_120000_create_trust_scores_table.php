<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('trust_scores', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade')->unique();
            $table->integer('score')->default(50); // Base score
            $table->integer('invite_count')->default(0); // Total invites
            $table->integer('valid_referrals')->default(0); // Valid referrals
            $table->integer('suspicious_count')->default(0); // Suspicious activities detected
            $table->boolean('is_flagged')->default(false); // Flagged for suspicious activity
            $table->text('flags_reason')->nullable(); // Why user was flagged
            $table->timestamp('last_invite_at')->nullable(); // Last referral created
            $table->timestamps();

            // Indexes for performance
            $table->index('score');
            $table->index('is_flagged');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trust_scores');
    }
};
