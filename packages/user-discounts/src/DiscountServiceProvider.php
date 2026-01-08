<?php

namespace UserDiscounts;

use Illuminate\Support\ServiceProvider;
use UserDiscounts\Services\DiscountManager;

class DiscountServiceProvider extends ServiceProvider
{
    public function register()
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/discounts.php', 'discounts');

        $this->app->singleton(DiscountManager::class, function () {
            return new DiscountManager();
        });
    }

    public function boot()
    {
        $this->publishes([
            __DIR__ . '/../config/discounts.php' => config_path('discounts.php'),
        ], 'discounts-config');

        $this->loadMigrationsFrom(__DIR__ . '/../database/migrations');
    }
}
