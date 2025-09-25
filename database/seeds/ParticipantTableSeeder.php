<?php

use Illuminate\Database\Seeder;

class ParticipantTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $group = \App\Models\Performance\ParticipantGroup::create([
            'studio_id' => 1
        ]);

        $group->students()->attach([1, 2, 3, 4, 5]);
    }
}
