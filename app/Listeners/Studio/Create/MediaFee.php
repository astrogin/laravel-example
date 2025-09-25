<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;
use App\Models\Studio\PrivilegeType;

class MediaFee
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

        if ($request->has('media_fee_opt_in')) {

            $privilegeType = PrivilegeType::getMediaFeeType();

            $studio->privileges()->create([
                'privilege_type_id' => $privilegeType->id,
                'description' => ['media_fee_opt_in' => $request->media_fee_opt_in]
            ]);
        }
    }
}
