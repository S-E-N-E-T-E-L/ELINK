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
        Schema::create('business_wallets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->decimal('balance', 15, 2)->default(0);
            $table->decimal('total_funded', 15, 2)->default(0);
            $table->decimal('total_spent', 15, 2)->default(0);
            $table->string('payment_method')->nullable(); // 'stripe', 'paypal', 'bank_transfer'
            $table->string('payment_account')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('last_funded_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_wallets');
    }
};
