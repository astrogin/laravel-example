<?php

use Illuminate\Database\Seeder;

class StudentTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Student\StudentClassification::insert([
            ['name' => 'select'],
            ['name' => 'nova'],
            ['name' => 'classic'],
        ]);

        \App\Models\Student\StudentFamily::insert([
            ['name' => 'Family 1'],
            ['name' => 'Family 2'],
            ['name' => 'Family 3'],
        ]);

        $studio = \App\Models\Studio\Studio::find(1);

        $studio->students()->createMany([
            [
                'student_classification_id' => 1,
                'first_name' => 'student1',
                'last_name' => 'stud',
                'gender' => 'male',
                'family_id' => 1,
                'birth_date' => '03-13-2012',
            ],
            [
                'student_classification_id' => 2,
                'first_name' => 'student2',
                'last_name' => 'stud',
                'gender' => 'female',
                'family_id' => 1,
                'birth_date' => '03-12-2011',
            ],
            [
                'student_classification_id' => 3,
                'first_name' => 'student3',
                'last_name' => 'stud',
                'gender' => 'other',
                'family_id' => 2,
                'birth_date' => '03-12-2010',
            ],
            [
                'student_classification_id' => 1,
                'first_name' => 'student1',
                'last_name' => str_random(),
                'gender' => 'male',
                'birth_date' => '03-12-2009',
            ],
            [
                'student_classification_id' => 2,
                'first_name' => 'student2',
                'last_name' => str_random(),
                'gender' => 'female',
                'birth_date' => '03-12-2008',
            ],
            [
                'student_classification_id' => 3,
                'first_name' => 'student3',
                'last_name' => str_random(),
                'gender' => 'other',
                'birth_date' => '03-12-2007',
            ],
            [
                'student_classification_id' => 1,
                'first_name' => 'student1',
                'last_name' => str_random(),
                'gender' => 'male',
                'birth_date' => '03-12-2006',
            ],
            [
                'student_classification_id' => 2,
                'first_name' => 'student2',
                'last_name' => str_random(),
                'gender' => 'female',
                'birth_date' => '03-12-2005',
            ],
            [
                'student_classification_id' => 3,
                'first_name' => 'student3',
                'last_name' => str_random(),
                'gender' => 'other',
                'birth_date' => '03-12-2004',
            ],
        ]);
    }
}
