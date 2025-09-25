<?php

namespace App\Services\Email\Parser;

class Pattern
{
    private $patterns = [

        'studio' => [
            'studioid',
            'studioname',
            'studioowner',
            'busphone',
            'cellphone',
            'homephone',
            'otherphone',
            'email',
            'lettercode',
            'address',
            'city',
            'state',
            'zip',
            'fax',
            'studiodirector',
        ],

        'reservation' => [
            'students_release_form',
            'resslots',
            'total_sum',
        ],

        'event' => [
            'eventlocation',
            'eventcity',
            'managerphone',
            'manageremail',
            'managername',
            'eventaddress',
            'finals',
            'eventstartdate',
            'eventenddate',
            'reserved',
            'maximum',
            'emptymusic',
        ],

        'payment' => [
            'sdt',
            'grp',
            'check_amount',
            'payid',
            'purchase_type',
        ],

        'user' => [
            'firstname',
            'lastname',
            'useremail',
            'userpassword',
        ],

        'admin' => [
            'adminpassword',
            'adminemail',
            'adminfirstname',
            'adminlastname',
        ],

        'system' => [
            'supportemail',
            'supporeprocessor',
            'base_url',
            'logo'
        ]
    ];

    /**
     * @param string $pattern
     * @return array|mixed
     */
    public function getPattern(string $pattern): array
    {
        foreach ($this->patterns as $handler => $patterns) {

            if (in_array($pattern, $patterns)) {

                return [$handler => $patterns];
            }
        }

        return [];
    }

    /**
     * @param string $pattern
     * @return bool
     */
    public function isPattern(string $pattern)
    {
        foreach ($this->patterns as $patterns) {

            if (in_array($pattern, $patterns)) {

                return true;
            }
        }

        return false;
    }

    /**
     * @return array
     */
    public function getValues()
    {
        $values = [];

        foreach ($this->patterns as $patterns) {
            $values = array_merge($values, array_values($patterns));
        }

        return $values;
    }
}