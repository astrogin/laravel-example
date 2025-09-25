<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class DiscountType extends Model
{
    const VOUCHER = 'voucher';
    const REBATE = 'rebate';
    const CERTIFICATE = 'certificate';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
    ];

    /**
     * @return mixed
     */
    public static function getCertificateType()
    {
        return self::where('name', self::CERTIFICATE)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getVoucherType()
    {
        return self::where('name', self::VOUCHER)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getRebateType()
    {
        return self::where('name', self::REBATE)->firstOrFail();
    }
}
