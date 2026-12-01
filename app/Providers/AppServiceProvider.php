<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL; // <-- Tambahkan ini

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Paksa pakai HTTPS kalau di server production (Railway)
        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
    }
}
