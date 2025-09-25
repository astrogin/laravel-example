<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;
use App\Models\Studio\PrivilegeType;
use Carbon\Carbon;

class FreeEntry
{
    /**
     * Handle the event.
     *
     * @param  StudioCreate $event
     * @return void
     */
    public function handle(StudioCreate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        if ($request->has('free_entry')) {

            $privilegeType = PrivilegeType::getFreeEntryType();

            $studio->privileges()->create([
                'privilege_type_id' => $privilegeType->id,
                'description' => $request->free_entry,
                'expired_date' => Carbon::parse($request->free_entry['expired_date']),
            ]);
        }
    }
}
