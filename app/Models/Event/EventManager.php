<?php

namespace App\Models\Event;

use Illuminate\Database\Eloquent\Model;

class EventManager extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'phone',
        'email',
    ];
}
