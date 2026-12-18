<?php

namespace Webkul\LocalApi\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class LocalApiServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * Fail closed: the routes only exist when a strong LOCAL_API_TOKEN is
     * configured. No token, no API. The token grants admin-level power
     * (config writes, cache clears), so it must stay in .env, never be
     * committed, and the host must not expose /api/local publicly.
     */
    public function boot(): void
    {
        $token = env('LOCAL_API_TOKEN');

        if (! $token || strlen($token) < 32) {
            return;
        }

        Route::middleware(['api', 'throttle:60,1', \Webkul\LocalApi\Http\Middleware\LocalApiAuth::class])
            ->prefix('api/local')
            ->group(__DIR__.'/../Routes/api-routes.php');
    }
}
