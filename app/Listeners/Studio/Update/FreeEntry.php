<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;
use App\Models\Studio\PrivilegeType;
use Carbon\Carbon;

class FreeEntry
{
    /**
     * Handle the event.
     *
     * @param  StudioUpdate $event
     * @return void
     */
    public function handle(StudioUpdate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        if ($request->has('free_entry')) {

            $privilegeType = PrivilegeType::getFreeEntryType();

            $freeEntry = $studio->freeEntry()->first();

            if ($freeEntry) {

                $freeEntry->update([
                    'description' => $request->free_entry,
                    'expired_date' => Carbon::parse($request->free_entry['expired_date']),
                ]);

            } else {

                $studio->privileges()->create([
                    'privilege_type_id' => $privilegeType->id,
                    'description' => $request->free_entry,
                    'expired_date' => Carbon::parse($request->free_entry['expired_date']),
                ]);
            }
        } else {

            $studio->freeEntry()->delete();
        }
    }
}
