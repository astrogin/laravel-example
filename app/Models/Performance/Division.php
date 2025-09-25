<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class Division extends Model
{
    const SOLO = 'Solo';
    const DUET_TRIO = 'Duet/Trio';
    const SMALL_GROUP = 'Small Group';
    const LARGE_GROUP = 'Large Group';
    const LINE = 'Line';
    const MEGA_LINE = 'Mega Line';

    const GROUP_DIVISIONS = [self::SMALL_GROUP, self::LARGE_GROUP, self::LINE, self::MEGA_LINE];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'name',
        'min_persons',
        'max_persons',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function costs()
    {
        return $this->morphMany('App\Models\Cost', 'costable');
    }

    /**
     * @return bool
     */
    public function isGroupDivision()
    {
        if (in_array($this->name, self::GROUP_DIVISIONS)) {

            return true;
        }

        return false;
    }
}
