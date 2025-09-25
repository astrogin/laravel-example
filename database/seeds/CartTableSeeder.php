<?php

use Illuminate\Database\Seeder;

class CartTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $cart = \App\Models\Studio\Studio::find(1)->cart()->create([]);

        $cart->performances()->attach(1);
    }
}
