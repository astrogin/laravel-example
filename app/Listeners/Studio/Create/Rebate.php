<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;
use App\Models\Studio\DiscountType;
use Carbon\Carbon;

class Rebate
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

        if ($request->has('rebate')) {

            $newRebate = $request->get('rebate');


            $discountType = DiscountType::getRebateType();

            $studio->discounts()->create([
                'discount_type_id' => $discountType->id,
                'description' => $newRebate['description'],
                'amount' => $newRebate['amount'],
                'expired_date' => Carbon::parse($newRebate['expired_date']),
            ]);

        }
    }
}
