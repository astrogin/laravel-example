<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class EventReservation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'event_id',
        'studio_id',
        'performance_count',
    ];
}
