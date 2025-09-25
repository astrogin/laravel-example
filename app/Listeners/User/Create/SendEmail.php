<?php

namespace App\Listeners\User\Create;

use App\Events\UserCreate;
use App\Mail\User\UserRegistered;
use Illuminate\Support\Facades\Mail;

class SendEmail
{
    /**
     * Handle the event.
     *
     * @param  UserCreate $event
     * @return void
     */
    public function handle(UserCreate $event)
    {
        $email = $event->user->emails()->firstOrFail()->email;

        Mail::to($email)->send(new UserRegistered($event->user, $event->password));
    }
}
