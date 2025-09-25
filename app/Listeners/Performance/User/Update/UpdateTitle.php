<?php

namespace App\Listeners\Performance\User\Update;

use App\Events\PerformanceUpdate;

class UpdateTitle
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

        if (isset($request['title']) && (bool)$request['title']) {

            if (count($request['students']) === 1) {

                $event->performance->title_id = $request['title']['id'];
                $event->performance->save();
            }
        }
    }
}
