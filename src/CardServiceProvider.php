<?php

namespace Naif\WorldClock;

use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use Laravel\Nova\Events\ServingNova;
use Laravel\Nova\Nova;

class CardServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->app->booted(function () {
            $this->routes();
        });

        Nova::serving(function (ServingNova $event) {
            Nova::script('world-clock', __DIR__.'/../dist/js/card.js');
            Nova::style('world-clock', __DIR__.'/../dist/css/card.css');
        });
    }

    /**
     * Register the card's routes.
     */
    protected function routes(): void
    {
        if ($this->app->routesAreCached()) {
            return;
        }

        // "nova:api" = config('nova.api_middleware'): the "nova" group plus Nova's
        // Authenticate and Authorize (viewNova gate) middleware. The bare "nova"
        // group does not authenticate since Nova 4.
        Route::middleware(['nova:api'])
            ->prefix('nova-vendor/world-clock')
            ->group(__DIR__.'/../routes/api.php');
    }

    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }
}
