<?php

namespace App\Http\Resources\User\Event;

use App\Models\Event\Event;
use Carbon\Carbon;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class EventResource extends JsonResource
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
            'finals' => $this->finals,
            'reservations' => $this->reservations,
            'performances' => $this->performances,
            'deadline' => $this->getDeadline($this->resource),
            'passed' => $this->isPassed($this->resource),
            'is_free_reserve_slots' => $this->isFreeReserveSlots($this->resource),
        ];
    }

    /**
     * @param $address
     * @return mixed
     */
    private function getAddress($address)
    {
        if ($address) {
            return $address->address;
        }

        return $address;
    }

    /**
     * @param Event $event
     * @return string
     */
    private function getDeadline(Event $event)
    {
        $deadline = Carbon::createFromFormat('m-d-Y', $event->start_date)
            ->subDays($event::DEADLINE)->format('m-d-Y');

        return $deadline;
    }

    /**
     * @param Event $event
     * @return bool
     */
    private function isPassed(Event $event)
    {
        $diff = Carbon::createFromFormat('m-d-Y', $event->start_date)->diff(Carbon::now())->invert;

        if ($diff) return false;
        return true;
    }

    /**
     * @param Event $event
     * @return bool
     */
    private function isFreeReserveSlots(Event $event)
    {
        $studio = Auth::user()->studio;

        $reservations = $event->reservations()->where('studio_id', $studio->id)->get();

        $reservedPerformances = 0;

        foreach ($reservations as $reservation) {

            $reservedPerformances = bcadd($reservation->performance_count, $reservedPerformances);
        }

        $createdPerformances = $studio->performances()->where('event_id', $event->id)->count();

        if ($createdPerformances < $reservedPerformances) {

            return true;
        }

        return false;
    }
}
