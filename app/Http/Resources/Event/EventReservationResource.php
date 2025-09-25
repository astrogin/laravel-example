<?php

namespace App\Http\Resources\Event;

use Illuminate\Http\Resources\Json\JsonResource;

class EventReservationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'location_name' => $this->location_name,
            'event_address' => $this->getAddress($this->address),
            'manager' => $this->manager,
            'start_date' => $this->start_date,
            'end_date' => $this->end_date,
            'student_solos_count' => $this->student_solos_count,
            'max_performances_count' => $this->max_performances_count,
            'reserved_performances_count' => $this->getReservedPerformances($this->reservations),
            'finals' => $this->finals,
        ];
    }

    public function getAddress($address)
    {
        if ($address) {
            return $address->address;
        }

        return $address;
    }

    /**
     * @param $reservations
     * @return int
     */
    public function getReservedPerformances($reservations)
    {
        $count = 0;

        foreach ($reservations as $reservation) {

            $count += (int)$reservation->performance_count;
        }

        return $count;
    }
}
