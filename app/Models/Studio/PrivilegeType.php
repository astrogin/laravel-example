<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class PrivilegeType extends Model
{
    const FREE_ENTRY = 'free_entry';
    const MEDIA_FEE_OPT_IN = 'media_fee_opt_in';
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
    public static function getFreeEntryType()
    {
        return self::where('name', self::FREE_ENTRY)->firstOrFail();
    }

    /**
     * @return mixed
     */
    public static function getMediaFeeType()
    {
        return self::where('name', self::MEDIA_FEE_OPT_IN)->firstOrFail();
    }
}
