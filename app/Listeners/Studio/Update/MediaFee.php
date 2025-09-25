<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;
use App\Models\Studio\PrivilegeType;

class MediaFee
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

        if ($request->has('media_fee_opt_in')) {

            $privilegeType = PrivilegeType::getMediaFeeType();

            $mediaFee = $studio->mediaFee()->first();

            if ($mediaFee) {

                $mediaFee->update([
                    'description' => ['media_fee_opt_in' => $request->media_fee_opt_in]
                ]);

            } else {

                $studio->privileges()->create([
                    'privilege_type_id' => $privilegeType->id,
                    'description' => ['media_fee_opt_in' => $request->media_fee_opt_in]
                ]);
            }
        } else {

            $studio->mediaFee()->delete();
        }
    }
}
