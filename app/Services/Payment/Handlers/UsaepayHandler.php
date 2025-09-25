<?php

namespace App\Services\Payment\Handlers;

use App\Services\Payment\UsaepayService;
use App\Types\Payment;

class UsaepayHandler implements HandlerInterface
{

    private $service;

    public function __construct(UsaepayService $service)
    {
        $this->service = $service;
    }

    public function handle(Payment $payment)
    {
        return $this->service->createTransaction($payment);
    }
}