<?php

use Illuminate\Database\Seeder;

class AddressTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $country = \App\Models\Address\Country::create(['name' => 'Test state']);
        $zip = \App\Models\Address\Zip::create(['name' => '230026']);
        $city = \App\Models\Address\City::create(['name' => 'Test City']);

        \App\Models\Address\Address::create([
            'country_id' => $country->id,
            'zip_id' => $zip->id,
            'city_id' => $city->id,
            'lat' => '48.880379',
            'lng' => '120.327007',
            'address' => 'Test Address',
            'full_address' => 'Test, Full, Address'
        ]);
    }
}
