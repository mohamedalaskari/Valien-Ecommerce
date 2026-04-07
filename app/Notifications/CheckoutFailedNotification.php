<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Notifications\Messages\MailMessage;

class CheckoutFailedNotification extends Notification
{
    use Queueable;

    public function __construct(public $order, public ?string $reason = null) {}

    public function via($notifiable)
    {
        return ['database', 'mail', 'sms', 'whatsapp'];
    }

    public function toMail($notifiable)
    {
        $mail = (new MailMessage)
            ->subject('عملية الدفع فشلت لطلبك #' . $this->order->id)
            ->line('محاولة الدفع للطلب رقم ' . $this->order->id . ' لم تكتمل.');

        if ($this->reason) {
            $mail->line('السبب: ' . $this->reason);
        }

        return $mail->action('إعادة المحاولة', route('checkout.retry', $this->order->id));
    }

    public function toArray($notifiable)
    {
        return [
            'order_id' => $this->order->id,
            'status'   => 'payment_failed',
            'reason'   => $this->reason,
        ];
    }
}
