<?php

namespace App\Providers;

use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        config(['app.timezone' => 'Asia/Jakarta']);
        date_default_timezone_set('Asia/Jakarta');

        // Di belakang tunnel / proxy HTTPS atau saat production
        if (request()->header('x-forwarded-proto') === 'https' || $this->app->environment('production')) {
            URL::forceScheme('https');
        }
    }
}