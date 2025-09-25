<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\User;
use App\Services\Email\Parser\ReplaceableDataType;

class UserHandler
{
    private $firstname;
    private $lastname;
    private $useremail;
    private $userpassword;

    /**
     * @param User $user
     */
    private function setData(User $user)
    {
        $this->firstname = $user->first_name;
        $this->lastname = $user->last_name;
        $this->useremail = $user->email;
        $this->userpassword = '';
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

        $this->setData($arguments[0]->getUser());

        return $this->{$name};
    }
}