<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class Studio extends Model
{
    const BUS_PHONE = 'bus_phone';
    const CELL_PHONE = 'cell_phone';
    const HOME_PHONE = 'home_phone';
    const OTHER_PHONE = 'other_phone';
    const FAX = 'fax';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'user_id',
        'name',
        'email',
        'contacts',
        'letter_code',
        'verified_at',
        'music_locked',
        'payment_locked',
        'critiques_file_link',
    ];

    /**
     * @param $value
     */
    public function setContactsAttribute($value)
    {
        if ($value) {

            $this->attributes['contacts'] = json_encode($value);
        }
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getContactsAttribute($value)
    {
        if ($value && is_string($value)) {

            return json_decode($value);
        }

        return $value;
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function user()
    {
        return $this->belongsTo('App\Models\User');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function payments()
    {
        return $this->hasMany('App\Models\Payment\Payment');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function addresses()
    {
        return $this->hasMany('App\Models\Studio\StudioAddress');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function localAddress()
    {
        return $this->hasOne('App\Models\Studio\StudioAddress')
            ->where('type', StudioAddress::STUDIO_LOCATION_TYPE);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function deliveryAddress()
    {
        return $this->hasOne('App\Models\Studio\StudioAddress')
            ->where('type', StudioAddress::DELIVERY_LOCATION_TYPE);
    }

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

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function privileges()
    {
        return $this->hasMany('App\Models\Studio\StudioPrivilege');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function freeEntry()
    {
        return $this->hasOne('App\Models\Studio\StudioPrivilege')
            ->where('privilege_type_id', PrivilegeType::getFreeEntryType()->id);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function mediaFee()
    {
        return $this->hasOne('App\Models\Studio\StudioPrivilege')
            ->where('privilege_type_id', PrivilegeType::getMediaFeeType()->id);
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function staff()
    {
        return $this->hasMany('App\Models\Studio\StudioStaff');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function students()
    {
        return $this->hasMany('App\Models\Student\Student');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function performances()
    {
        return $this->hasMany('App\Models\Performance\Performance');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function cart()
    {
        return $this->hasOne('App\Models\Cart\Cart');
    }
}
