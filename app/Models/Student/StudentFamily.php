<?php

namespace App\Models\Student;

use Illuminate\Database\Eloquent\Model;

class StudentFamily extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function students()
    {
        return $this->hasMany('App\Models\Student\Student', 'family_id');
    }
}
