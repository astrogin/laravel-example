<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class PerformanceStudent extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'performance_id',
        'student_id',
    ];
}
