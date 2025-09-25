<?php

use Illuminate\Database\Seeder;

class CategoryTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\Performance\Category::insert([
            ['name' => 'Ballet', 'abbreviation' => 'BA',],
            ['name' => 'Baton', 'abbreviation' => 'BT',],
            ['name' => 'Clogging', 'abbreviation' => 'CG',],
            ['name' => 'Character', 'abbreviation' => 'CH',],
            ['name' => 'Cheerleading', 'abbreviation' => 'CL',],
            ['name' => 'Contemporary', 'abbreviation' => 'CO',],
            ['name' => 'Folkloric', 'abbreviation' => 'FO',],
            ['name' => 'Hip Hop', 'abbreviation' => 'HH',],
            ['name' => 'Jazz', 'abbreviation' => 'JA',],
            ['name' => 'Lyrical', 'abbreviation' => 'LY',],
            ['name' => 'Modern', 'abbreviation' => 'MO',],
            ['name' => 'Musical Theatre', 'abbreviation' => 'MU',],
            ['name' => 'Acro/Gym Dance', 'abbreviation' => 'OO',],
            ['name' => 'Open', 'abbreviation' => 'OP',],
            ['name' => 'Pantomime/Lip Sync', 'abbreviation' => 'PA',],
            ['name' => 'Pointe', 'abbreviation' => 'PO',],
            ['name' => 'Pom Pon', 'abbreviation' => 'PP',],
            ['name' => 'Production', 'abbreviation' => 'PR',],
            ['name' => 'Song & Dance', 'abbreviation' => 'SO',],
            ['name' => 'Tap', 'abbreviation' => 'TA',],
            ['name' => 'Vocal', 'abbreviation' => 'VO',],
            ['name' => 'Wild Card', 'abbreviation' => 'WC',],
        ]);
    }
}
