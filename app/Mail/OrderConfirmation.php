<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;

class OrderConfirmation extends Mailable
{
    use Queueable, SerializesModels;

    public $order;
    public $isAdmin; 

    public function __construct(Order $order, $isAdmin = false)
    {
        $this->order = $order;
        $this->isAdmin = $isAdmin;
    }

    public function build()
    {
        $subject = $this->isAdmin 
            ? 'New Order Received - ' . $this->order->order_number 
            : 'Order Confirmation - ' . $this->order->order_number;

        return $this->subject($subject)
                    ->view('emails.order_confirmation')
                    ->with([
                        'order' => $this->order,
                        'isAdmin' => $this->isAdmin 
                    ]);
    }
}