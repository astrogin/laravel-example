<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Carbon;

class CostTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        \App\Models\CostName::insert([
            ['name' => 'early_bird'],
            ['name' => 'early_bird_plus'],
            ['name' => 'full_price'],

            ['name' => 'media_fee_student'],
            ['name' => 'media_fee_2nd_sibling'],

            ['name' => 'pre_registered'],
            ['name' => 'on_site'],

            ['name' => 'first_photo'],
            ['name' => 'next_photo'],

            ['name' => 'three_min_ext_time'],
            ['name' => 'six_min_ext_time'],
            ['name' => 'eight_min_ext_time'],

            ['name' => 'media_fee_add_sibling'],

            ['name' => 'reservation_performances']
        ]);

        \App\Models\Cost::insert([
            //fees for Solo division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 112,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 134,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 105,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 125,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 140,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 167,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            //fees for Duet/Trio division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 150,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 176,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 140,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 165,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 187,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 220,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],

            //fees for Small Group division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 48,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 61,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 57,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 60,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 76,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],

            //fees for Large Group division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 48,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 61,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 57,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 60,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 76,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],

            //fees for Line division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 48,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 61,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 57,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 60,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 76,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],

            //fees for Mega Line division
            [
                'cost_name_id' => 1,
                'type' => 'regional',
                'amount' => 48,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 1,
                'type' => 'final',
                'amount' => 61,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 2,
                'type' => 'final',
                'amount' => 57,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'regional',
                'amount' => 60,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 3,
                'type' => 'final',
                'amount' => 76,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Division::class,
                'season' => Carbon::create(2019)
            ],

            //time fees
            //three minutes
            [
                'cost_name_id' => 10,
                'type' => 'regional',
                'amount' => 3,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 10,
                'type' => 'final',
                'amount' => 3,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            //six minutes
            [
                'cost_name_id' => 11,
                'type' => 'regional',
                'amount' => 5,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 11,
                'type' => 'final',
                'amount' => 5,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            //eight minutes
            [
                'cost_name_id' => 12,
                'type' => 'regional',
                'amount' => 5,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 12,
                'type' => 'final',
                'amount' => 5,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\PerformanceExtraTime::class,
                'season' => Carbon::create(2019)
            ],
            //titles fees
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 1,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 2,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 3,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 4,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 5,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 6,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 7,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 7,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'regional',
                'amount' => 45,
                'costable_id' => 8,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 6,
                'type' => 'final',
                'amount' => 85,
                'costable_id' => 8,
                'costable_type' => \App\Models\Performance\Title::class,
                'season' => Carbon::create(2019)
            ],
        ]);

        \App\Models\Cost::insert([
            //media fees
            [
                'cost_name_id' => 4,
                'type' => 'regional',
                'amount' => 25,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 4,
                'type' => 'final',
                'amount' => 25,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 5,
                'type' => 'regional',
                'amount' => 15,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 5,
                'type' => 'final',
                'amount' => 15,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 13,
                'type' => 'regional',
                'amount' => 0,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 13,
                'type' => 'final',
                'amount' => 0,
                'season' => Carbon::create(2019)
            ],

            //photos fees
            [
                'cost_name_id' => 8,
                'type' => 'regional',
                'amount' => 30,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 8,
                'type' => 'final',
                'amount' => 40,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 9,
                'type' => 'regional',
                'amount' => 15,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 9,
                'type' => 'final',
                'amount' => 20,
                'season' => Carbon::create(2019)
            ],
            //reservation price
            [
                'cost_name_id' => 14,
                'type' => null,
                'amount' => 500,
                'season' => Carbon::create(2019)
            ],

            //titles fees
            [
                'cost_name_id' => 7,
                'type' => 'regional',
                'amount' => 55,
                'season' => Carbon::create(2019)
            ],
            [
                'cost_name_id' => 7,
                'type' => 'final',
                'amount' => 95,
                'season' => Carbon::create(2019)
            ],
        ]);
    }
}
