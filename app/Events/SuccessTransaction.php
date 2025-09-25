<?php

namespace App\Events;

use App\Models\Payment\Transaction;
use App\Services\Payment\PaymentResponse;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class SuccessTransaction
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $transaction;
    public $request;

    /**
     * SuccessTransaction constructor.
     * @param Transaction $transaction
     * @param $request
     */
    public function __construct(Transaction $transaction, $request)
    {
        $this->transaction = $transaction;
        $this->request = $request;
    }
}
