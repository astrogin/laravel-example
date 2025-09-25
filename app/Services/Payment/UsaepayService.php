<?php

namespace App\Services\Payment;

use App\Models\Studio\Studio;
use App\Types\Payment;
use PhpUsaepay\Client as UsaepaySDK;

class UsaepayService
{

    const SUCCESS = 'Approved';
    const ERROR = 'Error';

    /**
     * @var \PhpUsaepay\Client
     */
    private $client;
    private $result;

    /**
     * UsaepayService constructor.
     */
    public function __construct()
    {
        $this->client = new UsaepaySDK();
    }

    /**
     * @param Payment $payment
     * @return $this
     */
    public function createTransaction(Payment $payment)
    {
        /*$Address=array(
            'City' => 'Los Angeles',
            'Company' => 'Usaepay',
            'Country' => 'US',
            'Email' => 'support@usaepay.com',
            'FirstName' => 'PHP5',
            'LastName' => 'Example',
            'Phone' => '1-866-872-3729',
            'State' => 'CA',
            'Street' => '5500 Wilshire Blvd',
            'Zip' => '90036'
        );

        $request = [
            'Command' => 'sale',
            'AccountHolder' => 'John Doe',
            'Details' => [
                'Description' => 'Example Transaction',
                'Amount' => '4.00',
                'Invoice' => '44539'
            ],
            'CreditCardData' => [
                'CardNumber' => '4444555566667779',
                'CardExpiration' => '0919',
                'AvsStreet' => '1234 Main Street',
                'AvsZip' => '99281',
                'CardCode' => '999'
            ],
            'BillingAddress' => $Address,*
        ];*/

        $paymentModel = $payment->getPayment();
        $paymentData = $payment->getData();

        $request = [
            'Command' => 'sale',
            'AccountHolder' => $paymentData['card_name'],
            'Details' => $this->getDetails($paymentModel->description, $paymentModel->amount),
            'CreditCardData' => $this->getCardData($paymentData),
            'BillingAddress' => $this->getBillingAddress($paymentModel->studio)
        ];

        $this->result = $this->client->runTransaction($request);

        return $this;
    }

    /**
     * @return mixed
     */
    public function getDescription()
    {
        return $this->result;
    }

    /**
     * @param null $transaction
     * @return string
     */
    public function getError($transaction = null): string
    {
        if ($transaction) {
            throw_if(!is_object($transaction), new \Exception('transaction result isn\'t array'));
            throw_if(!isset($transaction->Error), new \Exception('error is empty'));

            return $transaction->Error;
        }
    }

    /**
     * @return bool
     */
    public function isSuccessTransaction()
    {

        throw_if(!is_array($this->result), new \Exception('transaction result isn\'t array'));

        if ($this->result['Result'] === $this::SUCCESS) {

            return true;
        }

        return false;
    }

    /**
     * @return string
     */
    public function getService()
    {
        return get_class($this);
    }

    /**
     * @return mixed
     */
    public function getStatus()
    {
        throw_if(!is_array($this->result), new \Exception('transaction result isn\'t array'));
        throw_if(!isset($this->result['Result']), new \Exception('result is empty'));

        return $this->result['Result'];
    }

    /**
     * @param Studio $studio
     * @return array
     */
    private function getBillingAddress(Studio $studio)
    {
        $billingAddress = [
            'City' => $studio->localAddress->address->city->name,
            'Company' => $studio->name,
            'Country' => $studio->localAddress->address->country->name,
            'Email' => $studio->email,
            'FirstName' => $studio->user->first_name,
            'LastName' => $studio->user->last_name,
            'Phone' => $studio->contacts[0]->phone,
            //'State' => 'CA',
            'Street' => $studio->localAddress->address->city->name,
            'Zip' => $studio->localAddress->address->zip->name
        ];

        return $billingAddress;
    }

    /**
     * @param array $card
     * @return array
     */
    private function getCardData(array $card)
    {
        $expDate = substr($card['exp_date'], 0, 2) . substr($card['exp_date'], -2, 2);

        $cardData = [
            'CardNumber' => $card['card_number'],
            'CardExpiration' => $expDate,
            'AvsStreet' => $card['address']['address'],
            'AvsZip' => $card['address']['zip'],
            'CardCode' => $card['cvv_code']
        ];

        return $cardData;
    }

    /**
     * @param string $description
     * @param int $amount
     * @return array
     */
    private function getDetails(string $description, int $amount)
    {
        list($usec, $sec) = explode(" ", microtime());

        $details = [
            'Description' => $description,
            'Amount' => $amount,
            'Invoice' => (float)$usec + (float)$sec
        ];

        return $details;
    }
}