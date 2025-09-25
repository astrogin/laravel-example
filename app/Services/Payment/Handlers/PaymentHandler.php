<?php

namespace App\Services\Payment\Handlers;

use App\Types\Payment;

class PaymentHandler implements HandlerInterface
{
    /**
     * @param Payment $payment
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Payment $payment)
    {
        $handler = $this->getMethodHandler($payment->getMethod());

        return $handler->handle($payment);
    }

    /**
     * @param $method
     * @return \Illuminate\Foundation\Application|mixed
     * @throws \Exception
     */
    private function getMethodHandler($method)
    {
        $handlers = $this->getHandlers();

        if (!$handlerClass = array_get($handlers, $method)) {
            throw new \Exception("Cannot find handler for payment method [$method]");
        }

        return app($handlerClass);
    }

    /**
     * @return \Illuminate\Config\Repository|mixed
     */
    private function getHandlers()
    {
        return config('payment.methods');
    }

}