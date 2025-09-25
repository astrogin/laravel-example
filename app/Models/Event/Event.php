<?php

namespace App\Models\Event;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    const PRE_DEADLINE = 35;
    const DEADLINE = 28;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'event_manager_id',
        'location_name',
        'student_solos_count',
        'finals',
        'max_performances_count',
        'start_date',
        'end_date',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function address()
    {
        return $this->hasOne('App\Models\Event\EventAddress')->with('address');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function reservations()
    {
        return $this->hasMany('App\Models\Event\EventReservation');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function performances()
    {
        return $this->hasMany('App\Models\Performance\Performance');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function manager()
    {
        return $this->belongsTo('App\Models\Event\EventManager', 'event_manager_id');
    }

    /**
     * @param $date
     * @return string
     */
    public function getStartDateAttribute($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('m-d-Y');
    }

    /**
     * @param $date
     * @return string
     */
    public function getEndDateAttribute($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('m-d-Y');
    }

    /**
     * @param $date
     * @return string
     */
    public function setStartDateAttribute($date)
    {
        $this->attributes['start_date'] = Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    }

    /**
     * @param $date
     * @return string
     */
    public function setEndDateAttribute($date)
    {
        $this->attributes['end_date'] = Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    }

    /**
     * @param $query
     * @param null $id
     * @return mixed
     */
    public function scopeByStudio($query, $id = null)
    {
        if (is_null($id)) {
            return $query;
        }

        return $query->whereHas('reservations', function ($query) use ($id) {

            return $query->where('studio_id', $id);
        });
    }
}
