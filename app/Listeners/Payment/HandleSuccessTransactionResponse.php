<?php

namespace App\Listeners\Payment;

use App\Events\SuccessTransaction;
use Illuminate\Support\Facades\Session;

class HandleSuccessTransactionResponse
{
    /**
     * Handle the event.
     *
     * @param  SuccessTransaction $event
     * @return void
     */
    public function handle(SuccessTransaction $event)
    {
        Session::put('success', 'Transaction successful');
    }
}
