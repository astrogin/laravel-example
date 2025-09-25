<?php

namespace App\Services\Payment;

use App\Models\Studio\Studio;
use App\Services\Algolia;
use App\Services\Payment\SDK\GreenMoney;
use App\Types\Payment;

class GreenMoneyService
{

    const SUCCESS = '0';

    private $client;
    private $result;
    private $states = [
        'Arizona' => 'AZ',
        'Alabama' => 'AL',
        'Alaska' => 'AK',
        'Arkansas' => 'AR',
        'California' => 'CA',
        'Colorado' => 'CO',
        'Connecticut' => 'CT',
        'Delaware' => 'DE',
        'Florida' => 'FL',
        'Georgia' => 'GA',
        'Hawaii' => 'HI',
        'Idaho' => 'ID',
        'Illinois' => 'IL',
        'Indiana' => 'IN',
        'Iowa' => 'IA',
        'Kansas' => 'KS',
        'Kentucky' => 'KY',
        'Louisiana' => 'LA',
        'Maine' => 'ME',
        'Maryland' => 'MD',
        'Massachusetts' => 'MA',
        'Michigan' => 'MI',
        'Minnesota' => 'MN',
        'Mississippi' => 'MS',
        'Missouri' => 'MO',
        'Montana' => 'MT',
        'Nebraska' => 'NE',
        'Nevada' => 'NV',
        'New Hampshire' => 'NH',
        'New Jersey' => 'NJ',
        'New Mexico' => 'NM',
        'New York' => 'NY',
        'North Carolina' => 'NC',
        'North Dakota' => 'ND',
        'Ohio' => 'OH',
        'Oklahoma' => 'OK',
        'Oregon' => 'OR',
        'Pennsylvania' => 'PA',
        'Rhode Island' => 'RI',
        'South Carolina' => 'SC',
        'South Dakota' => 'SD',
        'Tennessee' => 'TN',
        'Texas' => 'TX',
        'Utah' => 'UT',
        'Vermont' => 'VT',
        'Virginia' => 'VA',
        'Washington' => 'WA',
        'West Virginia' => 'WV',
        'Wisconsin' => 'WI',
        'Wyoming' => 'WY',
        'default' => 'NY',
    ];

    /**
     * GreenMoneyService constructor.
     */
    public function __construct()
    {
        $this->client = new GreenMoney('106906', 'bo9bx5fx3by', true);
    }

    /**
     * @param Payment $payment
     * @return $this|string
     */
    public function createTransaction(Payment $payment)
    {
        $paymentModel = $payment->getPayment();
        $transactionData = $payment->getData();
        $studio = $paymentModel->studio;
        $address = $transactionData['address'];

        /*$result = $this->client->singleCheck(
            'test test',
            'a.antonovich@wsmintl.com',
            '999-999-9997',
            '999-999-9997',
            'test full address',
            'test full address',
            'test city',
            'NY',
            '230026',
            'US',
            '000000000',
            10000002,
            'test bank name',
            'test memo',
            250.00,
            '12/14/2019'
        );*/

        $result = $this->client->singleCheck(
            $this->getName($transactionData),
            $studio->email,
            $this->getPhone($studio->contacts),
            $this->getPhone($studio->contacts),
            $address['address'],
            $address['address'],
            $address['city'],
            $this->getState($address['lat'], $address['lng']),
            $address['zip'],
            strtoupper($address['country_code']),
            $transactionData['routing_number'],
            (int)$transactionData['account_number'],
            $transactionData['bank_name'],
            '',
            $paymentModel->amount,
            $transactionData['check_date']
        );

        if (!$result) {
            return $this->client->getLastError();
        }

        $this->result = $result;

        return $this;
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
        throw_if(!isset($this->result['ResultDescription']), new \Exception('result is empty'));

        return $this->result['ResultDescription'];
    }

    /**
     * @return mixed
     */
    public function getDescription()
    {
        return $this->result;
    }

    /**
     * @return bool
     */
    public function isSuccessTransaction()
    {

        throw_if(!is_array($this->result), new \Exception('transaction result isn\'t array'));

        if ($this->result['Result'] === $this::SUCCESS && $this->result['Check_ID']) {

            return true;
        }

        return false;
    }

    /**
     * @param null $transaction
     * @return string
     */
    public function getError($transaction = null): string
    {
        if ($transaction) {
            throw_if(!is_object($transaction), new \Exception('transaction result isn\'t array'));
            throw_if(!isset($transaction->ResultDescription), new \Exception('error is empty'));

            return $transaction->ResultDescription;
        }
    }

    /**
     * @param array $data
     * @return string
     */
    private function getName(array $data)
    {
        return $data['first_name'] . ' ' . $data['last_name'];
    }

    /**
     * @param array $contacts
     * @return string
     */
    private function getPhone(array $contacts)
    {
        foreach ($contacts as $contact) {

            if ($contact->type === Studio::CELL_PHONE) {

                $phone = str_replace(' ', '', $contact->phone);

                $phone = preg_replace('~.*(\d{3})[^\d]{0,7}(\d{3})[^\d]{0,7}(\d{4}).*~', '$1-$2-$3', $phone);

                return $phone;
            }

        }

        return '999-999-9997';
    }

    /**
     * @param string $lat
     * @param string $lng
     * @return mixed|string
     */
    public function getState(string $lat, string $lng)
    {
        $algolia = new Algolia();
        $place = $algolia->search($lat, $lng);

        if (!isset($place->hits) || !count($place->hits)) return $this->states['default'];

        $address = $place->hits[0];

        if (!isset($address->administrative)
            || !count($address->administrative)
            || !array_key_exists($address->administrative[0], $this->states)
        ) {
            return 'NY';
        }

        return $this->states[$address->administrative[0]];
    }
}

