<?php

namespace Webkul\Poll\Providers;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Spatie\ResponseCache\Middlewares\DoNotCacheResponse;

class PollServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        $this->loadMigrationsFrom(__DIR__.'/../Database/Migrations');

        $this->loadTranslationsFrom(__DIR__.'/../Resources/lang', 'poll');

        $this->loadViewsFrom(__DIR__.'/../Resources/views', 'poll');

        // Poll pages are session-dependent (per-visitor verification state),
        // so they must never be served from the response cache.
        Route::middleware(['web', 'shop', DoNotCacheResponse::class])
            ->group(__DIR__.'/../Routes/shop-routes.php');
    }
}
