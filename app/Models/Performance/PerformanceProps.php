<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class PerformanceProps extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'performance_id',
        'set_up_time',
        'take_down_time',
        'description',
    ];
}
