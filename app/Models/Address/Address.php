<?php

namespace App\Models\Address;

use App\Services\Algolia;
use Illuminate\Database\Eloquent\Model;

class Address extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'country_id',
        'zip_id',
        'city_id',
        'lat',
        'lng',
        'address',
        'full_address'
    ];

    /**
     * @return mixed
     */
    /*public function getAddressAttribute()
    {
        $service = new Algolia();

        $address = $service->search($this->lat, $this->lng);

        return $service->formatToString($address);
    }*/

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function zip()
    {
        return $this->belongsTo('App\Models\Address\Zip');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function country()
    {
        return $this->belongsTo('App\Models\Address\Country');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function city()
    {
        return $this->belongsTo('App\Models\Address\City');
    }
}
