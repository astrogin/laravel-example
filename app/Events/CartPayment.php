<?php

namespace App\Events;

use App\Models\Cart\Cart;
use App\Models\Payment\Payment;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class CartPayment
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $cart;
    public $payment;

    /**
     * CartPayment constructor.
     * @param Cart $cart
     * @param Payment $payment
     */
    public function __construct(Cart $cart, Payment $payment)
    {
        $this->cart = $cart;
        $this->payment = $payment;
    }
}
