<?php

namespace Craftsys\Tests\Msg91;

use Craftsys\Msg91\Client;
use Illuminate\Foundation\Application;

class ServiceProviderTest extends TestCase
{
    /**
     * Define environment setup.
     *
     * @param  Application  $app
     * @return void
     */
    protected function getEnvironmentSetUp($app)
    {
        $app['config']->set('services.msg91.key', 'my_api_key');
    }

    /**
     * Test that we can create the Msg91 client
     * from container binding.
     *
     * @return void
     */
    public function test_client_resolution_from_container()
    {
        $client = app(Client::class);
        $this->assertInstanceOf(Client::class, $client);
    }
}
