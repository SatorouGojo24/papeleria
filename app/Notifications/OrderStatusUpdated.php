<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\MailMessage;
use App\Models\Order;

class OrderStatusUpdated extends Notification
{
    use Queueable;

    protected $order;

    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database']; // Envía la notificación a la base de datos
    }

    public function toArray($notifiable)
    {
        $statusMessage = ($this->order->status == 'completed') 
            ? 'ha sido ACEPTADO.'
            : 'ha sido NEGADO.';
            
        return [
            'order_id' => $this->order->id,
            'message' => "Tu pedido #{$this->order->id} {$statusMessage}",
        ];
    }
}