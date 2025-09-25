<?php

namespace App\Services\Email\Parser\Handlers;

use App\Services\Email\Parser\ReplaceableDataType;

class SystemHandler
{
    private $supportemail;
    private $supporeprocessor;
    private $base_url;
    private $logo;

    /**
     * @param array $data
     */
    private function setData(array $data)
    {
        $this->supportemail = 'support@example.com';
        $this->supporeprocessor = 'supporeprocessor';
        $this->base_url = base_path();
        $this->logo = 'logo';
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

        $this->setData($arguments[0]->getSystem());

        return $this->{$name};
    }
}