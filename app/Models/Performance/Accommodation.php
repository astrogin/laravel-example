<?php

namespace App\Models\Performance;

use Illuminate\Database\Eloquent\Model;

class Accommodation extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'performance_id',
        'description',
    ];

    /**
     * @param $value
     */
    public function setDescriptionAttribute($value)
    {
        if ($value) {

            $this->attributes['description'] = json_encode($value);
        }
    }

    /**
     * @param $value
     * @return mixed
     */
    public function getDescriptionAttribute($value)
    {
        if ($value && is_string($value)) {

            return json_decode($value);
        }

        return $value;
    }
}
