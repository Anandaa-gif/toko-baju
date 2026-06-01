<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class NewOrderNotification extends Notification implements ShouldQueue
{
    use Queueable;

    public $order;

    /**
     * Create a new notification instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail(object $notifiable): MailMessage
    {
        $orderId = str_pad($this->order->id, 5, '0', STR_PAD_LEFT);
        $total = number_format($this->order->total_price, 0, ',', '.');
        
        return (new MailMessage)
                    ->subject('Pesanan Baru Masuk! #' . $orderId)
                    ->greeting('Halo Admin!')
                    ->line('Ada pesanan baru masuk dari ' . $this->order->user->name . '.')
                    ->line('Total Pesanan: Rp' . $total)
                    ->action('Lihat Detail Pesanan', url('/admin/orders'))
                    ->line('Silakan cek dashboard admin untuk memproses pesanan ini.');
    }

    /**
     * Get the array representation of the notification.
     *
     * @return array<string, mixed>
     */
    public function toArray(object $notifiable): array
    {
        return [
            //
        ];
    }
}
