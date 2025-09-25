<?php

namespace App\Listeners\Payment;

use App\Events\SuccessTransaction;
use App\Models\Payment\Payment;

class PaymentSetSuccessStatus
{
    /**
     * Handle the event.
     *
     * @param  SuccessTransaction $event
     * @return void
     */
    public function handle(SuccessTransaction $event)
    {
        $payment = $event->transaction->payment;
        $payment->status = Payment::SUCCESS;
        $payment->save();
    }
}
