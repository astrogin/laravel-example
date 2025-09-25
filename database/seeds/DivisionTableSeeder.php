<?php

use Illuminate\Database\Seeder;

class DivisionTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Performance\Division::insert([
            ['name' => 'Solo', 'min_persons' => '1', 'max_persons' => '1'],
            ['name' => 'Duet/Trio', 'min_persons' => '2', 'max_persons' => '3'],
            ['name' => 'Small Group', 'min_persons' => '4', 'max_persons' => '9'],
            ['name' => 'Large Group', 'min_persons' => '10', 'max_persons' => '19'],
            ['name' => 'Line', 'min_persons' => '20', 'max_persons' => '999'],
            ['name' => 'Mega Line', 'min_persons' => '20', 'max_persons' => '999'],
        ]);
    }
}
