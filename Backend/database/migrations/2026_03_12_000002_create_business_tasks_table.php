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
        Schema::create('business_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('description');
            $table->enum('type', ['app_download', 'website_visit', 'survey', 'registration', 'custom']);
            $table->string('app_url')->nullable();
            $table->string('website_url')->nullable();
            $table->decimal('amount_per_user', 8, 2);
            $table->integer('target_users');
            $table->integer('completed_users')->default(0);
            $table->decimal('total_budget', 15, 2);
            $table->decimal('total_spent', 15, 2)->default(0);
            $table->string('category')->nullable();
            $table->text('requirements')->nullable();
            $table->enum('status', ['active', 'paused', 'completed', 'cancelled'])->default('active');
            $table->timestamp('starts_at')->nullable();
            $table->timestamp('ends_at')->nullable();
            $table->timestamps();
            
            $table->index('user_id');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('business_tasks');
    }
};
