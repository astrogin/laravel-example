<?php

namespace App\Listeners\Studio\Update;

use App\Events\StudioUpdate;
use App\Models\Studio\DiscountType;
use Carbon\Carbon;

class Voucher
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

        if ($request->has('voucher')) {

            $newVoucher = $request->get('voucher');
            $voucher = $studio->voucher()->first();

            if ($voucher) {

                $voucher->update([
                    'description' => $newVoucher['description'],
                    'amount' => $newVoucher['amount'],
                    'expired_date' => Carbon::parse($newVoucher['expired_date']),
                ]);

            } else {

                $discountType = DiscountType::getVoucherType();

                $studio->discounts()->create([
                    'discount_type_id' => $discountType->id,
                    'description' => $newVoucher['description'],
                    'amount' => $newVoucher['amount'],
                    'expired_date' => Carbon::parse($newVoucher['expired_date']),
                ]);
            }
        } else {

            $studio->voucher()->delete();
        }
    }
}
