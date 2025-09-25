<?php

namespace App\Listeners\Performance\User\Create;

use App\Events\PerformanceCreate;

class AddTitle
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

        if (isset($request['title']) && (bool)$request['title']) {

            if (count($request['students']) === 1) {

                $event->performance->title_id = $request['title']['id'];
                $event->performance->save();
            }
        }
    }
}
