<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\Payment\Payment;
use App\Services\Email\Parser\ReplaceableDataType;

class PaymentHandler
{
    private $sdt;
    private $grp;
    private $check_amount;
    private $payid;
    private $purchase_type;

    /**
     * @param Payment $payment
     */
    private function setData(Payment $payment)
    {
        $this->sdt = '';
        $this->grp = '';
        $this->check_amount = $payment->amount;
        $this->payid = $payment->id;
        $this->purchase_type = $payment->payment_type;
    }

    /**
     * @param $name
     * @param $arguments
     * @return mixed
     */
    public function __call($name, $arguments)
    {
        throw_if(isset($arguments[0]) && !($arguments[0] instanceof ReplaceableDataType),
            new \Exception('Different type, need ReplaceableDataType'));

        $this->setData($arguments[0]->getReservation());

        return $this->{$name};
    }
}