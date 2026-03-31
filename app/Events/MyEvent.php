<?php

namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcast;

class MyEvent implements ShouldBroadcast
{
    use Dispatchable, InteractsWithSockets, SerializesModels;


    public $otp;
    public $user_id;

    public function __construct($otp, $user_id)
    {
        $this->otp = $otp;
        $this->user_id = $user_id;
    }

    public function broadcastOn()
    {
        return new Channel('otp-channel');
    }

    public function broadcastAs()
    {
        return 'otp-send';
    }
}
