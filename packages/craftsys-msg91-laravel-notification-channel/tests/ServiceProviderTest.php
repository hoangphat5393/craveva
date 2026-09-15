<?php

namespace Craftsys\Tests\Notifications;

use Craftsys\Notifications\Channels\Msg91Channel;
use Illuminate\Foundation\Application;
use Illuminate\Notifications\ChannelManager;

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
     * Test that a channel is register with desired name
     *
     * @return void
     */
    public function test_channel_is_registered()
    {
        /** @var ChannelManager $manager */
        $manager = app(ChannelManager::class);
        $channel = $manager->channel('msg91');
        $this->assertInstanceOf(Msg91Channel::class, $channel);
    }
}
