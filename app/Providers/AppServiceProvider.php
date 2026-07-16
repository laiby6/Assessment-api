<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        // Limit candidates to 5 submission 
        RateLimiter::for('submissions', function (Request $request) {
            return Limit::perMinute(5)->by($request->ip());
        });

        // Limit browsing for evaluators
        RateLimiter::for('evaluation-api', function (Request $request) {
            return Limit::perMinute(60)->by($request->ip());
        });
    }
}