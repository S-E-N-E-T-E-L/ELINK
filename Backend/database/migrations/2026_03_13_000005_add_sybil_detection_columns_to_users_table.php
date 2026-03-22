<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add columns to users table if they don't exist
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'ip_address')) {
                $table->string('ip_address', 45)->nullable();
            }
            if (!Schema::hasColumn('users', 'device_fingerprint')) {
                $table->string('device_fingerprint')->nullable();
            }
            if (!Schema::hasColumn('users', 'invite_count')) {
                $table->integer('invite_count')->default(0);
            }
            if (!Schema::hasColumn('users', 'activity_score')) {
                $table->integer('activity_score')->default(0);
            }
            if (!Schema::hasColumn('users', 'last_invite_at')) {
                $table->timestamp('last_invite_at')->nullable();
            }
            if (!Schema::hasColumn('users', 'is_flagged')) {
                $table->boolean('is_flagged')->default(false);
            }
            if (!Schema::hasColumn('users', 'fraud_status')) {
                $table->enum('fraud_status', ['clean', 'suspicious', 'blocked'])->default('clean');
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $columns = [
                'ip_address',
                'device_fingerprint',
                'invite_count',
                'activity_score',
                'last_invite_at',
                'is_flagged',
                'fraud_status'
            ];
            
            foreach ($columns as $column) {
                if (Schema::hasColumn('users', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
