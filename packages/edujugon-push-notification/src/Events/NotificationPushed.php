<?php

namespace Edujugon\PushNotification\Events;

use Edujugon\PushNotification\PushNotification;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class NotificationPushed
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    /**
     * @var PushNotification
     */
    public $push;

    /**
     * Create a new event instance.
     */
    public function __construct(PushNotification $push)
    {
        $this->push = $push;
    }
}
