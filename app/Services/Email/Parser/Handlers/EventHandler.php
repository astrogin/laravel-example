<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\Event\Event;
use App\Services\Email\Parser\ReplaceableDataType;

class EventHandler
{

    private $eventlocation = '';
    private $eventcity = '';
    private $managerphone = '';
    private $manageremail = '';
    private $managername = '';
    private $eventaddress = '';
    private $finals = '';
    private $eventstartdate = '';
    private $eventenddate = '';
    private $reserved = '';
    private $maximum = '';
    private $emptymusic = '';

    /**
     * @param Event $event
     */
    private function setData(Event $event)
    {
        $this->eventlocation = $event->location_name;
        $this->eventcity = $event->address->address->city->name;
        $this->eventaddress = $event->address->address->full_address;

        $this->managerphone = $event->manager->phone;
        $this->manageremail = $event->manager->email;
        $this->managername = $event->manager->name;

        $this->finals = $event->finals ? 'without finals' : 'with finals';
        $this->eventstartdate = $event->start_date;
        $this->eventenddate = $event->end_date;
        $this->reserved = $event->reservations()->count();
        $this->maximum = $event->max_performances_count;

        $this->emptymusic = '';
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

        $this->setData($arguments[0]->getEvent());

        return $this->{$name};
    }
}