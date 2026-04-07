<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CheckoutSuccessNotification extends Notification
{
    use Queueable;

    public function __construct(public $order) {}

    public function via($notifiable)
    {
        return ['database', 'mail', 'sms', 'whatsapp'];
    }

    public function toMail($notifiable)
    {
        return (new MailMessage)
            ->subject('تم تأكيد طلبك #' . $this->order->id)
            ->line('شكراً لشرائك من متجرنا.')
            ->line('رقم الطلب: ' . $this->order->id)
            ->line('إجمالي المبلغ: ' . $this->order->total)
            ->action('تتبع طلبك', route('orders.show', $this->order->id));
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'status'   => 'paid',
            'total'    => $this->order->total,
        ];
    }
}
