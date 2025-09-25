<?php

namespace App\Listeners\Performance\User\Update;

use App\Events\PerformanceUpdate;
use App\Models\Student\Student;

class UpdateStudents
{
    /**
     * Handle the event.
     *
     * @param  PerformanceUpdate $event
     * @return void
     */
    public function handle(PerformanceUpdate $event)
    {
        $students = $event->request->performance['students'];
        $event->performance->students()->delete();

        $studentIds = [];

        foreach ($students as $student) {
            $student['studio_id'] = $event->studio->id;
            $studentIds[] = Student::firstOrCreate($student)->id;
        }

        $event->performance->students()->attach($studentIds);
    }
}
