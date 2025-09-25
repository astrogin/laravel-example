<?php

namespace App\Listeners\Performance\User\Create;

use App\Events\PerformanceCreate;

class AddAccommodations
{
    /**
     * Handle the event.
     *
     * @param  PerformanceCreate $event
     * @return void
     */
    public function handle(PerformanceCreate $event)
    {
        $request = $event->request->performance;

        if (isset($request['accommodation']) && (bool)$request['accommodation']['necessary']) {

            $event->performance->accommodation()->create([
                'description' => [
                    'can_entry' => $request['accommodation']['can_entry'],
                    'cant_entry' => $request['accommodation']['cant_entry'],
                ]
            ]);
        }
    }
}
