<?php

namespace Craftsys\Tests\Msg91;

use Craftsys\Msg91\Facade\Msg91 as Facade;
use Craftsys\Msg91\Msg91LaravelServiceProvider as ServiceProvider;
use Illuminate\Foundation\Application;
use Orchestra\Testbench\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    /**
     * Get package providers.
     *
     * @param  Application  $app
     * @return array
     */
    protected function getPackageProviders($app)
    {
        return [
            ServiceProvider::class,
        ];
    }

    /**
     * Get package aliases.
     *
     * @param  Application  $app
     * @return array
     */
    protected function getPackageAliases($app)
    {
        return [
            'Msg91' => Facade::class,
        ];
    }
}
