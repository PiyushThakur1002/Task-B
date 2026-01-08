<?php

namespace UserDiscounts\Tests;

use Orchestra\Testbench\TestCase as OrchestraTestCase;
use UserDiscounts\DiscountServiceProvider;

abstract class TestCase extends OrchestraTestCase
{

    protected function getPackageProviders($app)
    {
        return [
            DiscountServiceProvider::class,
        ];
    }


    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);

        
         $this->loadMigrationsFrom(__DIR__ . '/../../database/migrations');
    }
}
