<?php

namespace App\Models\Student;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    const CLASSIC = 'classic';
    const SELECT = 'select';
    const NOVA = 'nova';

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'student_classification_id',
        'family_id',
        'first_name',
        'last_name',
        'gender',
        'birth_date',
    ];

    protected $appends = ['age'];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function classification()
    {
        return $this->belongsTo('App\Models\Student\StudentClassification', 'student_classification_id');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function studio()
    {
        return $this->belongsTo('App\Models\Studio\Studio');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function family()
    {
        return $this->belongsTo('App\Models\Student\StudentFamily');
    }

    /**
     * @param $date
     * @return string
     */
    public function getBirthDateAttribute($date)
    {
        return Carbon::createFromFormat('Y-m-d', $date)->format('m-d-Y');
    }

    /**
     * @param $date
     * @return string
     */
    public function setBirthDateAttribute($date)
    {
        $this->attributes['birth_date'] = Carbon::createFromFormat('m-d-Y', $date)->format('Y-m-d');
    }

    /**
     * @param $query
     * @param null $id
     * @return mixed
     */
    public function scopeByStudio($query, $id = null)
    {
        if (is_null($id)) {
            return $query;
        }

        return $query->whereHas('studio', function ($query) use ($id) {

            return $query->where('id', $id);
        });
    }

    /**
     * @return mixed
     */
    public function getAgeAttribute()
    {
        return Carbon::createFromFormat('m-d-Y', $this->birth_date)->age;
    }
}
