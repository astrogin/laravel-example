<?php

namespace App\Rules\Event;

use Illuminate\Contracts\Validation\Rule;

class CheckFreeReservation implements Rule
{
    private $event;
    private $freeSlots;

    /**
     * CheckFreeReservation constructor.
     */
    public function __construct()
    {
        $this->event = request()->route()->parameter('event');
    }

    /**
     * Determine if the validation rule passes.
     *
     * @param  string $attribute
     * @param  mixed $value
     * @return bool
     */
    public function passes($attribute, $value)
    {
        $reserved = 0;

        foreach ($this->event->reservations as $reservation) {
            $reserved += (int)$reservation->performance_count;
        }

        $this->freeSlots = (int)$this->event->max_performances_count - (int)$reserved;

        if ($this->freeSlots < $value) {
            return false;
        }

        return true;
    }

    /**
     * Get the validation error message.
     *
     * @return string
     */
    public function message()
    {
        return 'You can reserve only.' . $this->freeSlots;
    }
}
