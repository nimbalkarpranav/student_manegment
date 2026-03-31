<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderConfirmedNotification extends Notification
{
    use Queueable;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    // store in database
    public function via($notifiable)
    {
        return ['database'];
    }

    // data that Flutter will receive
    public function toDatabase($notifiable)
    {
        return [
            'title' => 'Order Confirmed',
            'message' => 'Your order '.$this->order->order_number.' has been confirmed.',
            'order_id' => $this->order->id,
            'total_amount' => $this->order->total_amount
        ];
    }
}
