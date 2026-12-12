<?php

namespace App\Providers;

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
        // Vercel terminates TLS at its edge; generate https URLs so forms and assets are not blocked as mixed content.
        if ($this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}
