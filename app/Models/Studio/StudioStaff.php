<?php

namespace App\Models\Studio;

use Illuminate\Database\Eloquent\Model;

class StudioStaff extends Model
{
    const OWNER = 'owner';
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'first_name',
        'last_name',
        'position',
        'email',
    ];
}
