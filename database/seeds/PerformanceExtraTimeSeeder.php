<?php

use Illuminate\Database\Seeder;

class PerformanceExtraTimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Performance\PerformanceExtraTime::insert([
            ['name' => 'Expanded Time', 'time' => '480'],
            ['name' => 'Group Extended Time', 'time' => '360'],
            ['name' => 'Solo & Duet/Trio Extended Time', 'time' => '195']
        ]);
    }
}
