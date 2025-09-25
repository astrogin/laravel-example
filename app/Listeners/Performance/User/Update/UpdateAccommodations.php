<?php

namespace App\Listeners\Performance\User\Update;

use App\Events\PerformanceUpdate;

class UpdateAccommodations
{
    /**
     * Handle the event.
     *
     * @param  PerformanceUpdate $event
     * @return void
     */
    public function handle(PerformanceUpdate $event)
    {
        $request = $event->request->performance;


        if (isset($request['accommodation']) && (bool)$request['accommodation']['necessary']) {

            $accommodation = $event->performance->accommodation()->first();

            if ($accommodation) {

                $accommodation->description = [
                    'can_entry' => $request['accommodation']['can_entry'],
                    'cant_entry' => $request['accommodation']['cant_entry'],
                ];

                $accommodation->save();

            } else {

                $event->performance->accommodation()->create([
                    'description' => [
                        'can_entry' => $request['accommodation']['can_entry'],
                        'cant_entry' => $request['accommodation']['cant_entry'],
                    ]
                ]);
            }
        }

        if (isset($request['accommodation']) && !(bool)$request['accommodation']['necessary']) {

            $event->performance->accommodation()->delete();
        }
    }
}
