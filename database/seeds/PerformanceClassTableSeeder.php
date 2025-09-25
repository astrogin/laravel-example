<?php

use Illuminate\Database\Seeder;

class PerformanceClassTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Performance\PerformanceClass::insert([
            ['name' => 'Petite', 'min_age' => '1', 'max_age' => '8'],
            ['name' => 'Junior', 'min_age' => '9', 'max_age' => '11'],
            ['name' => 'Teen', 'min_age' => '12', 'max_age' => '14'],
            ['name' => 'Senior', 'min_age' => '15', 'max_age' => '19'],
            ['name' => 'Adult', 'min_age' => '20', 'max_age' => '99'],
        ]);
    }
}
