<?php

namespace Mkb\Ghupshup;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Notification;
use Mkb\Ghupshup\Channels\GupshupChannel;

class GupshupServiceProvider extends ServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/gupshup.php' => config_path('gupshup.php'),
            ], 'config');
        }

        Notification::extend(config('gupshup.channel_name', 'gupshup'), function ($app) {
            return $app->make(GupshupChannel::class);
        });
    }

    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/gupshup.php',
            'gupshup'
        );

        $this->app->singleton(GupshupService::class, function ($app) {
            return new GupshupService();
        });

        $this->app->alias(GupshupService::class, 'gupshup');
    }
}
