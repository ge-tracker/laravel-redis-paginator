<?php

namespace GeTracker\LaravelRedisPaginator\Tests;

use GeTracker\LaravelRedisPaginator\LaravelRedisPaginatorServiceProvider;
use Orchestra\Testbench\TestCase as Orchestra;

class TestCase extends Orchestra
{
    public function setUp(): void
    {
        parent::setUp();

        // loadMigrationsFrom() doesn't run them on testbench 6–8
        $this->artisan('migrate', ['--path' => __DIR__ . '/database/migrations', '--realpath' => true])->run();
        $this->withFactories(__DIR__ . '/database/factories');
    }

    protected function getPackageProviders($app)
    {
        return [
            LaravelRedisPaginatorServiceProvider::class,
        ];
    }

    public function getEnvironmentSetUp($app)
    {
        $app['config']->set('database.default', 'sqlite');
        $app['config']->set('database.connections.sqlite', [
            'driver' => 'sqlite',
            'database' => ':memory:',
            'prefix' => '',
        ]);
    }
}
