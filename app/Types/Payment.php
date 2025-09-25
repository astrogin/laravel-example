<?php

namespace App\Types;

use App\Models\Payment\Payment as PaymentModel;

class Payment
{
    private $method;
    private $data;
    private $payment;

    public function __construct(string $method, PaymentModel $payment, $data = null)
    {
        $this->method = $method;
        $this->payment = $payment;
        $this->data = $data;
    }

    /**
     * @return string
     */
    public function getMethod(): string
    {
        return $this->method;
    }

    /**
     * @param string $method
     */
    public function setMethod(string $method)
    {
        $this->method = $method;
    }

    /**
     * @return mixed
     */
    public function getData()
    {
        return $this->data;
    }

    /**
     * @param mixed $data
     */
    public function setData($data)
    {
        $this->data = $data;
    }

    /**
     * @return PaymentModel
     */
    public function getPayment(): PaymentModel
    {
        return $this->payment;
    }

    /**
     * @param PaymentModel $payment
     */
    public function setPayment(PaymentModel $payment)
    {
        $this->payment = $payment;
    }


}
