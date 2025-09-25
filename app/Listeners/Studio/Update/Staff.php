<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;

class Staff
{
    /**
     * Handle the event.
     *
     * @param  StudioUpdate  $event
     * @return void
     */
    public function handle(StudioUpdate $event)
    {
        $studio = $event->studio;
        $request = $event->request;

        $studio->staff()->delete();

        $studio->staff()->createMany($request->staff);
    }
}
