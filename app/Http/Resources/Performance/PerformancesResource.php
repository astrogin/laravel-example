<?php

namespace App\Http\Resources\Performance;

use App\Models\Performance\Performance;
use Illuminate\Http\Resources\Json\JsonResource;

class PerformancesResource extends JsonResource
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
            'division' => $this->division->name,
            'category' => $this->category->name,
            'average_age' => $this->getAverageAge($this->resource),
            'level' => $this->level,
            'class' => $this->class,
            'title' => $this->title ? $this->title->name : '',
            'entry_amount' => $this->entry_amount,
            'media_opt_amount' => $this->media_opt_amount,
            'extra_time_amount' => $this->extra_time_amount,
            'title_amount' => $this->title_amount,
            'total_amount' => $this->total_amount
        ];
    }

    /**
     * @param Performance $performance
     * @return string
     */
    public function getAverageAge(Performance $performance)
    {
        $age = 0;

        foreach ($performance->students as $student) {

            $age = bcadd($age, $student->age);
        }

        return bcdiv($age, $performance->students()->count());

    }
}
