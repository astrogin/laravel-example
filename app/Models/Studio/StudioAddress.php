<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class StudioAddress extends Model
{

    const STUDIO_LOCATION_TYPE = 'studio_location';
    const DELIVERY_LOCATION_TYPE = 'delivery_location';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'address_id',
        'studio_id',
        'type',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address\Address');
    }
}
