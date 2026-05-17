<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Schema;
use Illuminate\Pagination\Paginator;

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
        // Only set default string length if database is available
        try {
            Schema::defaultStringLength(191);
        } catch (\Exception $e) {
            // Database not available, skip this setting
        }
        
        Paginator::useBootstrapFive();
    }
}
