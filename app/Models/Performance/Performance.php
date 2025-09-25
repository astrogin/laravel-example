<?php

namespace App\Models\Performance;

use App\Models\Cost;
use App\Models\CostName;
use App\Models\Student\Student;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Performance extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'studio_id',
        'event_id',
        'division_id',
        'category_id',
        'title_id',
        'name',
        'time',
        'extra_time_id'
    ];

    protected $appends = [
        'class',
        'level',
        'entry_amount',
        'media_opt_amount',
        'extra_time_amount',
        'title_amount',
        'total_amount',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function props()
    {
        return $this->hasOne('App\Models\Performance\PerformanceProps');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function accommodation()
    {
        return $this->hasOne('App\Models\Performance\Accommodation');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function students()
    {
        return $this->belongsToMany('App\Models\Student\Student', 'performance_students', 'performance_id', 'student_id');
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
    public function division()
    {
        return $this->belongsTo('App\Models\Performance\Division');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function category()
    {
        return $this->belongsTo('App\Models\Performance\Category');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function extraTime()
    {
        return $this->belongsTo('App\Models\Performance\PerformanceExtraTime');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function event()
    {
        return $this->belongsTo('App\Models\Event\Event');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function title()
    {
        return $this->belongsTo('App\Models\Performance\Title');
    }

    /**
     * @return mixed
     */
    public function getClassAttribute()
    {
        $age = 0;

        foreach ($this->students as $student) {

            $age = bcadd($age, $student->age);
        }

        $averageAge = bcdiv($age, $this->students()->count());

        $class = PerformanceClass::where([['min_age', '<=', $averageAge], ['max_age', '>=', $averageAge]])->firstOrFail();

        return $class->name;
    }

    /**
     * @return mixed
     */
    public function getLevelAttribute()
    {
        $students = $this->students()->with('classification')->get();

        $classifications = [Student::SELECT => 0, Student::CLASSIC => 0, Student::NOVA => 0];

        foreach ($students as $student) {
            $classifications[$student->classification->name] += 1;
        }

        return array_search(max($classifications), $classifications);
    }

    /**
     * @return null|string
     */
    public function getEntryAmountAttribute()
    {
        $event = $this->event;

        $now = Carbon::now();
        $days = $now->diffInDays(Carbon::createFromFormat('m-d-Y', $event->start_date), false);

        $costName = CostName::getCostByDay($days);

        $division = $this->division;
        $costType = $event->finals ? Cost::FINAL_TYPE : Cost::REGIONAL_TYPE;

        $cost = $division->costs()->where([['type', $costType], ['cost_name_id', $costName->id]])->first();

        if (!$cost) return 0;

        if ($division->isGroupDivision()) {

            return bcmul($cost->amount, $this->students()->count(), 2);
        }

        return $cost->amount;
    }

    /**
     * @return int|null|string
     */
    public function getMediaOptAmountAttribute()
    {
        if (!$this->studio->mediaFee) return 0;

        $mediaOptCost = 0;
        $costType = $this->event->finals ? Cost::FINAL_TYPE : Cost::REGIONAL_TYPE;

        $families = $this->students()->whereNotNull('family_id')->pluck('family_id');

        if (!$families->isEmpty()) {

            $mediaStudentCost = Cost::where([
                ['type', $costType],
                ['cost_name_id', CostName::getStudentMedia()->id]
            ])->first();

            $mediaSiblingCost = Cost::where([
                ['type', $costType],
                ['cost_name_id', CostName::getSiblingMedia()->id]
            ])->first();

            if (!$mediaStudentCost && !$mediaSiblingCost) return $mediaOptCost;

            foreach (array_count_values($families->toArray()) as $familyCount) {

                if ($familyCount === 1) {
                    $mediaOptCost = bcadd($mediaOptCost, $mediaStudentCost->amount);
                }

                if ($familyCount > 1) {
                    $mediaOptCost = bcadd($mediaOptCost, bcadd($mediaStudentCost->amount, $mediaSiblingCost->amount));
                }
            }
        }

        return $mediaOptCost;
    }

    /**
     * @return int|null
     */
    public function getExtraTimeAmountAttribute()
    {
        if (!$this->extraTime) return 0;

        $costType = $this->event->finals ? Cost::FINAL_TYPE : Cost::REGIONAL_TYPE;

        $cost = $this->extraTime->costs()->where('type', $costType)->first();

        if (!$cost) return 0;

        return $cost->amount;
    }

    /**
     * @return int|null
     */
    public function getTitleAmountAttribute()
    {
        if (!$this->title) return 0;

        $costType = $this->event->finals ? Cost::FINAL_TYPE : Cost::REGIONAL_TYPE;

        $cost = $this->title->costs()->where('type', $costType)->first();

        if (!$cost) return 0;

        return $cost->amount;
    }

    /**
     * @return int|null
     */
    public function getTotalAmountAttribute()
    {
        $total = bcadd(
            bcadd($this->entry_amount, $this->media_opt_amount),
            bcadd($this->extra_time_amount, $this->title_amount)
        );

        return $total;
    }
}
