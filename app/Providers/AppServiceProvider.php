<?php

namespace App\Providers;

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
        \Carbon\Carbon::setLocale('id');
        date_default_timezone_set('Asia/Jakarta');

        $forceHttps = \App\Models\Setting::getValue('force_https');

        if ($forceHttps === 'true') {
            \Illuminate\Support\Facades\URL::forceScheme('https');
        } elseif ($forceHttps === 'false') {
            \Illuminate\Support\Facades\URL::forceScheme('http');
        } else {
            // Fallback to environment based logic if setting not set
            if (env('APP_ENV') !== 'local') {
                \Illuminate\Support\Facades\URL::forceScheme('https');
            } else {
                \Illuminate\Support\Facades\URL::forceScheme('http');
            }
        }
    }
}
