<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;
use App\Models\Studio\DiscountType;
use Carbon\Carbon;

class Certificate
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

        $studio->certificates()->delete();

        if ($request->has('certificates')) {

            $certificates = $request->get('certificates');

            $discountType = DiscountType::getCertificateType();

            foreach ($certificates as $key => $value) {

                $certificates[$key]['discount_type_id'] = $discountType->id;
                $certificates[$key]['expired_date'] = Carbon::parse($certificates[$key]['expired_date']);
            }

            $studio->discounts()->createMany($certificates);

        }
    }
}
