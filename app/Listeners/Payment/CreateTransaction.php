<?php

namespace App\Listeners\Payment;

use App\Events\FailedTransaction;
use App\Events\PaymentCreate;
use App\Events\SuccessTransaction;
use App\Services\Payment\Handlers\PaymentHandler;
use App\Types\Payment as PaymentType;

class CreateTransaction
{
    /**
     * @param PaymentCreate $event
     */
    public function handle(PaymentCreate $event)
    {
        $paymentData = $event->paymentData;
        $payment = $event->payment;

        $paymentType = new PaymentType($paymentData['system_type'], $payment, $paymentData);
        $paymentHandler = new PaymentHandler();

        $transactionService = $paymentHandler->handle($paymentType);

        $transaction = $payment->transactions()->create([
            'service' => $transactionService->getService(),
            'status' => $transactionService->getStatus(),
            'description' => $transactionService->getDescription()
        ]);

        if ($transactionService->isSuccessTransaction()) {

            event(new SuccessTransaction($transaction, $paymentData));

        } else {

            event(new FailedTransaction($transaction, $paymentData));
        }
    }
}
