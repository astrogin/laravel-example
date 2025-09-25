<?php

namespace App\Http\Resources\Performance;

use App\Models\Performance\Category;
use App\Models\Performance\Division;
use App\Models\Performance\PerformanceExtraTime;
use App\Models\Performance\Title;
use App\Models\Student\StudentClassification;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Auth;

class PerformanceCreateResource extends JsonResource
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
            'event' => $this->resource,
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
}
