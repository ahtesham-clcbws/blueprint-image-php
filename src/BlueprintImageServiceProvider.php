<?php

namespace Ahtesham\BlueprintImage;

use Illuminate\Support\ServiceProvider;

/**
 * @property \Illuminate\Foundation\Application $app
 * @method void publishes(array $paths, $groups = null)
 */
class BlueprintImageServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->app->singleton('blueprint-image', function ($app) {
            return new BlueprintImage();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/blueprint-image.php' => method_exists($this->app, 'configPath') ? $this->app->configPath('blueprint-image.php') : null,
            ], 'config');
        }
    }
}
