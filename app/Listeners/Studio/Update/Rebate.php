<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;
use App\Models\Studio\DiscountType;
use Carbon\Carbon;

class Rebate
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

        if ($request->has('rebate')) {

            $newRebate = $request->get('rebate');

            $rebate = $studio->rebate()->first();

            if ($rebate) {

                $rebate->update([
                    'description' => $newRebate['description'],
                    'amount' => $newRebate['amount'],
                    'expired_date' => Carbon::parse($newRebate['expired_date']),
                ]);

            } else {

                $discountType = DiscountType::getRebateType();

                $studio->discounts()->create([
                    'discount_type_id' => $discountType->id,
                    'description' => $newRebate['description'],
                    'amount' => $newRebate['amount'],
                    'expired_date' => Carbon::parse($newRebate['expired_date']),
                ]);
            }

        } else {

            $studio->rebate()->delete();
        }
    }
}
