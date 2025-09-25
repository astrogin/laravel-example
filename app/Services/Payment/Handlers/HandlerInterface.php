<?php

namespace App\Services\Payment\Handlers;

use \App\Types\Payment as PaymentType;

interface HandlerInterface
{
    /**
     * @param PaymentType $payment
     * @return mixed
     */
    public function handle(PaymentType $payment);
}