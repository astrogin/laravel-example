<?php

use Illuminate\Database\Seeder;

class TitleTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Performance\Title::insert([
            ['name' => 'Junior Miss StarQuest', 'min_age' => '9', 'max_age' => '11'],
            ['name' => 'Junior Mr. StarQuest', 'min_age' => '9', 'max_age' => '11'],
            ['name' => 'Mr. StarQuest', 'min_age' => '15', 'max_age' => '19'],
            ['name' => 'Miss StarQuest', 'min_age' => '15', 'max_age' => '19'],
            ['name' => 'Petite Miss StarQuest', 'min_age' => '1', 'max_age' => '8'],
            ['name' => 'Petite Mr. StarQuest', 'min_age' => '1', 'max_age' => '8'],
            ['name' => 'Teen Miss StarQuest', 'min_age' => '12', 'max_age' => '14'],
            ['name' => 'Teen Mr. StarQuest', 'min_age' => '12', 'max_age' => '14'],
        ]);
    }
}
