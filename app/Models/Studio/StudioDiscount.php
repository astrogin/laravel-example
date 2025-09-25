<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class StudioDiscount extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'discount_type_id',
        'description',
        'amount',
        'expired_date',
    ];

    /**
     * @param $value
     */
    public function setDescriptionAttribute($value)
    {
        if ($value) {

            $this->attributes['description'] = json_encode($value);
        }
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getDescriptionAttribute($value)
    {
        if ($value && is_string($value)) {

            return json_decode($value);
        }

        return $value;
    }
}
