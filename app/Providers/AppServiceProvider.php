<?php

namespace App\Providers;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\URL;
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
        $isProduction = app()->isProduction();

        // Catch N+1 queries during development
        Model::preventLazyLoading(!$isProduction);

        // Catch unguarded mass assignment issues during development
        Model::preventSilentlyDiscardingAttributes(!$isProduction);

        if ($isProduction) {
            config(['app.debug' => false]);
        }

        // Force HTTPS scheme + secure cookies when the app is served over TLS.
        // Controlled via APP_FORCE_HTTPS so the same build works on plain HTTP
        // LAN deployments and HTTPS domains.
        if (env('APP_FORCE_HTTPS', false)) {
            config(['session.secure' => true]);
            URL::forceScheme('https');
        }
    }
}
