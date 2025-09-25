<?php

namespace App\Listeners\User\Create;

use App\Events\UserCreate;
use App\Models\EmailType;

class AttachEmail
{
    /**
     * Handle the event.
     *
     * @param  UserCreate $event
     * @return void
     */
    public function handle(UserCreate $event)
    {
        $emailType = EmailType::getWorkingEmail();

        $event->user->emails()->create([
            'email_type_id' => $emailType->id,
            'email' => $event->user->username
        ]);
    }
}
