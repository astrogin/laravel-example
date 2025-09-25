<?php

namespace App\Models\Payment;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'payment_id',
        'service',
        'status',
        'description',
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

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function payment()
    {
        return $this->belongsTo('App\Models\Payment\Payment');
    }

}
