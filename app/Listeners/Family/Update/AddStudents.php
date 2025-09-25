<?php

namespace App\Listeners\Family\Update;

use App\Events\FamilyUpdate;
use App\Models\Student\Student;
use Carbon\Carbon;

class AddStudents
{
    /**
     * Handle the event.
     *
     * @param  FamilyUpdate  $event
     * @return void
     */
    public function handle(FamilyUpdate $event)
    {
        $request = $event->request;
        $studio = $event->studio;
        $family = $event->family;

        Student::where('family_id', $family->id)->update(['family_id' => null]);

        if (isset($request->family['students'])) {

            foreach ($request->family['students'] as $student) {

                $student['studio_id'] = $studio->id;

                $existedStudent = Student::where([
                    ['studio_id', $studio->id],
                    ['first_name', $student['first_name']],
                    ['last_name', $student['last_name']],
                    ['student_classification_id', $student['student_classification_id']],
                    ['gender', $student['gender']],
                    ['birth_date', Carbon::createFromFormat('m-d-Y', $student['birth_date'])->format('Y-m-d')]
                ])->first();

                if (!$existedStudent) {
                    $student['family_id'] = $family->id;
                    Student::create($student);
                } else {
                    $existedStudent->family_id = $family->id;
                    $existedStudent->save();
                }
            }
        }
    }
}
