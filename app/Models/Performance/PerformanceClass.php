<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class PerformanceClass extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'min_age',
        'max_age',
    ];
}
