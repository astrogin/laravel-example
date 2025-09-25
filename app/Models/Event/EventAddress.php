<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class EventAddress extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'address_id',
        'event_id',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function address()
    {
        return $this->belongsTo('App\Models\Address\Address')->with('zip', 'country', 'city');
    }
}
