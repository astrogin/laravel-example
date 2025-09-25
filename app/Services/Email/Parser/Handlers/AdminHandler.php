<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\User;
use App\Services\Email\Parser\ReplaceableDataType;

class AdminHandler
{
    private $adminfirstname;
    private $adminlastname;
    private $adminemail;
    private $adminpassword;

    /**
     * @param User $user
     */
    private function setData(User $user)
    {
        $this->adminfirstname = $user->first_name;
        $this->adminlastname = $user->last_name;
        $this->adminemail = $user->email;
        $this->adminpassword = '';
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

        $this->setData($arguments[0]->getAdmin());

        return $this->{$name};
    }
}