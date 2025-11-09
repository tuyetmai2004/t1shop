<?php

namespace App\Mail;

use App\Models\Order;
use Illuminate\Bus\Queueable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Mail\Mailable;

class OrderPlacedMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(public Order $order) {}

    public function build()
    {
        return $this->subject('Xác nhận đơn hàng #' . $this->order->id)
            ->markdown('emails.orders.placed', [
                'order' => $this->order,
                'user'  => $this->order->user,           // nếu có quan hệ user()
                'items' => $this->order->items()->with('product')->get(),
            ]);
    }
}
