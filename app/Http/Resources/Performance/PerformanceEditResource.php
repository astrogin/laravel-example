<?php

namespace App\Http\Resources\Performance;

use App\Models\Performance\Category;
use App\Models\Performance\Division;
use App\Models\Performance\PerformanceExtraTime;
use App\Models\Performance\Title;
use App\Models\Student\StudentClassification;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PerformanceEditResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  \Illuminate\Http\Request $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'students' => $this->students,
            'division' => $this->division_id,
            'title' => [
                'necessary' => (int)(bool)$this->title_id,
                'id' => $this->title_id
            ],
            'category' => $this->category_id,
            'run_time' => [
                'minutes' => bcdiv($this->time, 60, 0),
                'seconds' => bcmod($this->time, 60),
            ],
            'accommodation' => [
                'necessary' => $this->accommodation ? true : false,
                'can_entry' => $this->getAccommodationCan($this->accommodation),
                'cant_entry' => $this->getAccommodationCant($this->accommodation)
            ],
            'props' => [
                'necessary' => $this->props ? true : false,
                'description' => $this->props ? $this->props->description : null,
                'set_up' => [
                    'minutes' => $this->props ? bcdiv($this->props->set_up_time, 60, 0) : null,
                    'seconds' => $this->props ? bcmod($this->props->set_up_time, 60) : null,
                ],
                'down' => [
                    'minutes' => $this->props ? bcdiv($this->props->take_down_time, 60, 0) : null,
                    'seconds' => $this->props ? bcmod($this->props->take_down_time, 60) : null,
                ]
            ],
            'extra_time' => $this->extra_time_id,
            'event' => $this->event,
            'divisions' => Division::all(),
            'titles' => Title::all(),
            'categories' => Category::all(),
            'extra_times' => PerformanceExtraTime::all(),
            'student' => [
                'students' => Auth::user()->studio->students,
                'classifications' => StudentClassification::all()
            ]
        ];
    }

    /**
     * @param $accommodation
     * @return null
     */
    private function getAccommodationCan($accommodation)
    {
        if (!$accommodation) return null;

        if (is_object($accommodation->description) && $accommodation->description->can_entry) {

            return $accommodation->description->can_entry;
        }

        return null;
    }

    /**
     * @param $accommodation
     * @return null
     */
    private function getAccommodationCant($accommodation)
    {
        if (!$accommodation) return null;

        if (is_object($accommodation->description) && $accommodation->description->cant_entry) {

            return $accommodation->description->cant_entry;
        }

        return null;
    }
}
