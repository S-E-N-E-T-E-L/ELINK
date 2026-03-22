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
        Schema::table('users', function (Blueprint $table) {
            // Add earner balance column if it doesn't exist
            if (!Schema::hasColumn('users', 'earner_balance')) {
                $table->decimal('earner_balance', 15, 2)->default(0)->after('user_type');
            }
            
            // Add referral balance column if it doesn't exist
            if (!Schema::hasColumn('users', 'referral_balance')) {
                $table->decimal('referral_balance', 15, 2)->default(0)->after('earner_balance');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['earner_balance', 'referral_balance']);
        });
    }
};
