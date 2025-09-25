<?php

namespace App\Services\Email\Parser\Handlers;

use App\Models\Event\EventReservation;
use App\Services\Email\Parser\ReplaceableDataType;

class ReservationHandler
{
    private $students_release_form;
    private $resslots;
    private $total_sum;

    /**
     * @param EventReservation $reservation
     */
    private function setData(EventReservation $reservation)
    {
        $this->students_release_form = '';
        $this->resslots = $reservation->performance_count;
        $this->total_sum = '';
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