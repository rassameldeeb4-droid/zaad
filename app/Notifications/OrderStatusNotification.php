<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderStatusNotification extends Notification
{
    use Queueable;

    public Order $order;
    public string $title;
    public string $body;

    public function __construct(Order $order, string $title, string $body)
    {
        $this->order = $order;
        $this->title = $title;
        $this->body = $body;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => $this->title,
            'body' => $this->body,
            'order_id' => $this->order->id,
            'url' => url('/admin/orders/' . $this->order->id . '/edit'),
        ];
    }
}
