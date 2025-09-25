<?php

namespace App\Listeners\Payment;

use App\Events\FailedTransaction;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;

class HandleErrorTransactionResponse
{
    /**
     * Handle the event.
     *
     * @param  FailedTransaction $event
     * @return void
     */
    public function handle(FailedTransaction $event)
    {
        $transaction = $event->transaction;
        $transactionService = app($transaction->service);
        $error = $transactionService->getError($transaction->description);

        Session::put('error', $error);
        Log::error("Transaction Error $transaction->id , $error");
    }
}
