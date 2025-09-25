<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;

class Bill
{
    /**
     * Handle the event.
     *
     * @param  StudioCreate $event
     * @return void
     */
    public function handle(StudioCreate $event)
    {
        //$event->studio->bill()->create(['amount' => 0]);
    }
}
