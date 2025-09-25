<?php

namespace App\Listeners\Cart;

use App\Events\CartPayment;
use App\Models\Payment\Payment;

class ClearCart
{
    /**
     * Handle the event.
     *
     * @param  CartPayment $event
     * @return void
     */
    public function handle(CartPayment $event)
    {
        $payment = Payment::find($event->payment->id);

        if ($payment->status === Payment::SUCCESS) {

            $event->cart->performances()->detach();

        }
    }
}
