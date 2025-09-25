<?php

namespace App\Listeners\Studio\Create;

use App\Events\StudioCreate;
use App\Models\Studio\DiscountType;
use Carbon\Carbon;

class Voucher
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

        if ($request->has('voucher')) {

            $newVoucher = $request->get('voucher');

            $discountType = DiscountType::getVoucherType();

            $studio->discounts()->create([
                'discount_type_id' => $discountType->id,
                'description' => $newVoucher['description'],
                'amount' => $newVoucher['amount'],
                'expired_date' => Carbon::parse($newVoucher['expired_date']),
            ]);
        }
    }
}
