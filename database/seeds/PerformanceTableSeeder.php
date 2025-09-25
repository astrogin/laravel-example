<?php

use Illuminate\Database\Seeder;

class PerformanceTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $performance = \App\Models\Performance\Performance::create([
            'studio_id' => 1,
            'event_id' => 1,
            'division_id' => 1,
            'category_id' => 1,
            'title_id' => 2,
            'name' => 'Test performance',
            'extra_time_id' => 1,
            'time' => '182',
        ]);

        $performance->props()->create([
            'set_up_time' => '64',
            'take_down_time' => '64',
            'description' => 'Small Desk',
        ]);

        $performance->accommodation()->create([
            'description' => [
                'can_entry' => 'On Sunday',
                'cant_entry' => 'On sunday for Religious reasons - Need dance to compete on Friday or Saturday'
            ],
        ]);

        $performance->students()->attach([1, 2, 3]);
    }
}
