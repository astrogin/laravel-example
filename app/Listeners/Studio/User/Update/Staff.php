<?php

namespace App\Listeners\Studio\User\Update;

use App\Events\User\StudioUpdate;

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
