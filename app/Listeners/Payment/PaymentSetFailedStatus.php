<?php

namespace App\Listeners\Payment;

use App\Events\FailedTransaction;
use App\Models\Payment\Payment;

class PaymentSetFailedStatus
{
    /**
     * Handle the event.
     *
     * @param  FailedTransaction $event
     * @return void
     */
    public function handle(FailedTransaction $event)
    {
        $payment = $event->transaction->payment;
        $payment->status = Payment::FAILED;
        $payment->save();
    }
}
