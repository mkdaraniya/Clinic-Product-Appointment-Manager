<?php

namespace App\Providers;

use App\Models\Appointment;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use App\Observers\ActivityObserver;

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
        Product::observe(ActivityObserver::class);
        Appointment::observe(ActivityObserver::class);
        User::observe(ActivityObserver::class);
    }
}
