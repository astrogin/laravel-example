<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\Studio\Studio;
use App\Models\Studio\StudioStaff;
use App\Services\Email\Parser\ReplaceableDataType;

class StudioHandler
{
    private $studioid = '';
    private $studioname = '';
    private $studioowner = '';
    private $busphone = '';
    private $cellphone = '';
    private $homephone = '';
    private $otherphone = '';
    private $email = '';
    private $lettercode = '';
    private $address = '';
    private $city = '';
    private $state = '';
    private $zip = '';
    private $fax = '';
    private $studiodirector = '';

    /**
     * @param Studio $studio
     */
    private function setData(Studio $studio)
    {
        $this->studioid = $studio->id;
        $this->studioname = $studio->name;

        $owner = $studio->staff()->where('position', StudioStaff::OWNER)->first();
        $this->studiodirector = $this->studioowner = $owner ? $owner->first_name . ' ' . $owner->last_name : null;

        foreach ($studio->contacts as $contact) {
            switch ($contact->type) {
                case Studio::BUS_PHONE:
                    $this->busphone = $contact->phone;
                    continue;
                case Studio::CELL_PHONE:
                    $this->cellphone = $contact->phone;
                    continue;
                case Studio::HOME_PHONE:
                    $this->homephone = $contact->phone;
                    continue;
                case Studio::OTHER_PHONE:
                    $this->otherphone = $contact->phone;
                    continue;
                case Studio::FAX:
                    $this->fax = $contact->phone;
                    continue;
            }
        }

        $this->email = $studio->email;
        $this->lettercode = $studio->letter_code;

        $address = $studio->localAddress->address;
        $this->address = $address->full_address;
        $this->city = $address->city->name;
        $this->state = $address->city->name;
        $this->zip = $address->zip->name;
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

        $this->setData($arguments[0]->getStudio());

        return $this->{$name};
    }
}