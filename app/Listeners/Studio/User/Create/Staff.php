<?php

namespace App\Listeners\Studio\User\Create;

use App\Events\User\StudioCreate;

class Staff
{
    /**
     * @param StudioCreate $event
     */
    public function handle(StudioCreate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        $studio->staff()->createMany($request->staff);
    }
}
