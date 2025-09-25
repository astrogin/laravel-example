<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class ParticipantGroup extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function students()
    {
        return $this->belongsToMany('App\Models\Student\Student', 'participant_group_student');
    }
}
