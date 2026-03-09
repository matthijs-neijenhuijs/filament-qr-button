<?php

namespace MatthijsNeijenhuijs\FilamentQrButton;

use Illuminate\Support\ServiceProvider;

class FilamentQrButtonServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/filament-qr-button.php',
            'filament-qr-button'
        );
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'filament-qr-button');
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');

        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/filament-qr-button.php' => config_path('filament-qr-button.php'),
            ], 'filament-qr-button-config');

            $this->publishes([
                __DIR__.'/../resources/views' => resource_path('views/vendor/filament-qr-button'),
            ], 'filament-qr-button-views');

            $this->publishes([
                __DIR__.'/../resources/views/qr-code-column.blade.php' => resource_path('views/vendor/filament-qr-button/qr-code-column.blade.php'),
            ], 'filament-qr-button-table-view');

            $this->publishes([
                __DIR__.'/../resources/views/pdf/qr-code.blade.php' => resource_path('views/vendor/filament-qr-button/pdf/qr-code.blade.php'),
            ], 'filament-qr-button-pdf-view');
        }
    }
}
