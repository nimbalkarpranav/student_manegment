<?php
namespace App\Events;

use Illuminate\Broadcasting\Channel;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class OtpEvent implements ShouldBroadcastNow
{
    use Dispatchable, SerializesModels;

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

    public function broadcastWith()
    {
        return [
            'otp' => $this->otp,
            'user_id' => $this->user_id,
        ];
    }

    

}
