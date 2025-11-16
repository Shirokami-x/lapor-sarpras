<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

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
        // Set timezone untuk Carbon
        date_default_timezone_set('Asia/Jakarta');
        Carbon::setLocale('id');
        
        // Set locale Indonesia untuk Carbon
        setlocale(LC_TIME, 'id_ID.UTF-8', 'id_ID', 'Indonesian');
        
        // Define Gates
        Gate::define('manage institutions', function ($user) {
            return $user->hasRole(['admin', 'petugas']);
        });
    }
}
