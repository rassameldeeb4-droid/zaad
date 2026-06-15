<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class NewOrderNotification extends Notification
{
    use Queueable;

    public Order $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'title' => 'طلب جديد #' . $this->order->id,
            'body' => 'تم إنشاء طلب جديد بواسطة ' . ($this->order->user->name ?? 'مستخدم') . ' - ' . ($this->order->patient_name ?? ''),
            'order_id' => $this->order->id,
            'url' => url('/admin/orders/' . $this->order->id . '/edit'),
        ];
    }
}
