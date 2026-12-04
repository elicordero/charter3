<?php

declare(strict_types=1);

namespace Charter3\Charter3;

use Illuminate\Support\Facades\Blade;
use Illuminate\Support\ServiceProvider;

class Charter3ServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/charter3.php', 'charter3');

        $this->app->singleton(Charter3::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/charter3.php');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'charter3');

        Blade::componentNamespace('Charter3\\Charter3\\View\\Components', 'charter3');

        if (! $this->app->runningInConsole()) {
            return;
        }

        $this->publishes([
            __DIR__.'/../config/charter3.php' => config_path('charter3.php'),
        ], ['charter3', 'charter3-config']);

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/charter3'),
        ], ['charter3', 'charter3-views']);
    }
}
