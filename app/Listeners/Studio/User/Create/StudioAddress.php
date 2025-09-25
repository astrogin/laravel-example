<?php

namespace App\Listeners\Studio\User\Create;

use App\Events\User\StudioCreate;
use App\Models\Address\City;
use App\Models\Address\Address;
use App\Models\Address\Country;
use App\Models\Address\Zip;
use App\Models\Studio\StudioAddress as StudioAddressModel;

class StudioAddress
{
    /**
     * Handle the event.
     *
     * @param  StudioCreate $event
     * @return void
     */
    public function handle(StudioCreate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        $newAddress = $request->get('main_studio_address');

        $city = City::firstOrCreate(['name' => $newAddress['city']]);
        $country = Country::firstOrCreate(['name' => $newAddress['country']]);
        $zip = Zip::firstOrCreate(['name' => $newAddress['zip']]);

        $studioAddress = Address::create([
            'country_id' => $country->id,
            'zip_id' => $zip->id,
            'city_id' => $city->id,
            'lat' => $newAddress['lat'],
            'lng' => $newAddress['lng'],
            'full_address' => $newAddress['full_address'],
            'address' => $newAddress['address']
        ]);

        $studio->addresses()->create([
            'address_id' => $studioAddress->id,
            'type' => StudioAddressModel::STUDIO_LOCATION_TYPE
        ]);
    }
}
