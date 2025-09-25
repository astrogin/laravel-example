<?php

namespace App\Services\Payment\Handlers;

use App\Services\Payment\GreenMoneyService;
use App\Types\Payment;

class GreenMoneyHandler implements HandlerInterface
{

    private $service;

    public function __construct(GreenMoneyService $service)
    {
        $this->service = $service;
    }

    public function handle(Payment $payment)
    {
        return $this->service->createTransaction($payment);
    }
}