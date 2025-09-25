<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;

class Staff
{
    /**
     * Handle the event.
     *
     * @param  StudioCreate  $event
     * @return void
     */
    public function handle(StudioCreate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        $studio->staff()->createMany($request->staff);
    }
}
