<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class StudioBill extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'amount',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function discounts()
    {
        return $this->hasMany('App\Models\Studio\StudioDiscount');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function certificates()
    {
        return $this->hasMany('App\Models\Studio\StudioDiscount')
            ->where('discount_type_id', DiscountType::getCertificateType()->id);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function voucher()
    {
        return $this->hasOne('App\Models\Studio\StudioDiscount')
            ->where('discount_type_id', DiscountType::getVoucherType()->id);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function rebate()
    {
        return $this->hasOne('App\Models\Studio\StudioDiscount')
            ->where('discount_type_id', DiscountType::getRebateType()->id);
    }
}
