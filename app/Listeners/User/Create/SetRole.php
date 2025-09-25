<?php

namespace App\Listeners\User\Create;

use App\Events\UserCreate;
use App\Models\Role;

class SetRole
{
    /**
     * Handle the event.
     *
     * @param  UserCreate $event
     * @return void
     */
    public function handle(UserCreate $event)
    {
        $event->user->roles()->attach($event->role);
    }
}
