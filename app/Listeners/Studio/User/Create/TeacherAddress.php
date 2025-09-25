<?php

namespace App\Listeners\Studio\User\Create;

use App\Events\User\StudioCreate;
use App\Models\Address\Address;
use App\Models\Address\City;
use App\Models\Address\Country;
use App\Models\Address\Zip;
use App\Models\Studio\StudioAddress as StudioAddressModel;

class TeacherAddress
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

        if ($request->has('same_address_as_studio')) {
            return;
        }

        if ($request->has('teacher_packet_address')) {

            $newAddress = $request->get('teacher_packet_address');

            $city = City::firstOrCreate(['name' => $newAddress['city']]);
            $country = Country::firstOrCreate(['name' => $newAddress['country']]);
            $zip = Zip::firstOrCreate(['name' => $newAddress['zip']]);

            $address = Address::create([
                'country_id' => $country->id,
                'zip_id' => $zip->id,
                'city_id' => $city->id,
                'lat' => $newAddress['lat'],
                'lng' => $newAddress['lng'],
                'full_address' => $newAddress['full_address'],
                'address' => $newAddress['address']
            ]);

            $studio->addresses()->create([
                'address_id' => $address->id,
                'type' => StudioAddressModel::DELIVERY_LOCATION_TYPE
            ]);
        }
    }
}
