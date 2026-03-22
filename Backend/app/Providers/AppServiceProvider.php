<?php

namespace App\Providers;

use App\Models\Referral;
use App\Models\User;
use App\Observers\ReferralObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Register observers
        Referral::observe(ReferralObserver::class);
        User::observe(UserObserver::class);
    }
}
