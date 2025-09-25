<?php

namespace App\Events;

use App\Models\Payment\Payment;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class PaymentCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payment;
    public $paymentData;

    /**
     * PaymentCreate constructor.
     * @param $paymentData
     * @param Payment $payment
     */
    public function __construct($paymentData, Payment $payment)
    {
        $this->payment = $payment;
        $this->paymentData = $paymentData;
    }
}
