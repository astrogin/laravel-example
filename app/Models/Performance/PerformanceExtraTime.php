<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class PerformanceExtraTime extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'time',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function costs()
    {
        return $this->morphMany('App\Models\Cost', 'costable');
    }
}
