<?php

namespace App\Listeners\Payment;

use App\Events\ReservationPerformances;
use App\Models\Payment\Payment;

class ReservePerformances
{
    /**
     * @param ReservationPerformances $event
     */
    public function handle(ReservationPerformances $event)
    {
        $payment = Payment::find($event->payment->id);

        if ($payment->status === Payment::SUCCESS) {

            $reservation = $event->event->reservations()->create([
                'studio_id' => $event->studio->id,
                'performance_count' => $event->request->payment['performance_count']
            ]);

            $payment->reservations()->attach($reservation);

        }
    }
}
