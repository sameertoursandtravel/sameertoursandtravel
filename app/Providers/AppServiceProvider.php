<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Production traffic is always served over HTTPS (Laravel Cloud edge).
        if ($this->app->isProduction()) {
            URL::forceHttps();
        }

        Vite::prefetch(concurrency: 3);
    }
}
