<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $domain = env('APP_DOMAIN', parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST));

        config(['app.domain' => $domain && $domain !== 'localhost' ? $domain : null]);
    }

    public function boot(): void
    {
        RateLimiter::for('public-forms', function (Request $request) {
            return Limit::perMinute(5)
                ->by($request->ip() ?: 'unknown')
                ->response(fn() => response()->json(['message' => 'Terlalu banyak permintaan. Silakan coba lagi dalam 1 menit.'], 429));
        });

        RateLimiter::for('api', function (Request $request) {
            return Limit::perMinute(60)->by($request->user()?->id ?: $request->ip());
        });
    }
}
