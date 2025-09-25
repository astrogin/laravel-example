<?php

namespace App\Listeners\Performance\User\Create;

use App\Events\PerformanceCreate;
use App\Models\Student\Student;

class AddStudents
{
    /**
     * Handle the event.
     *
     * @param  PerformanceCreate $event
     * @return void
     */
    public function handle(PerformanceCreate $event)
    {
        $students = $event->request->performance['students'];

        $studentIds = [];

        foreach ($students as $student) {
            $student['studio_id'] = $event->studio->id;
            $studentIds[] = Student::firstOrCreate($student)->id;
        }

        $event->performance->students()->attach($studentIds);
    }
}
