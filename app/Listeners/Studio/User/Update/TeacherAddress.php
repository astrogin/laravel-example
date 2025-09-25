<?php

namespace App\Listeners\Studio\User\Update;

use App\Events\User\StudioUpdate;
use App\Models\Address\Address;
use App\Models\Address\City;
use App\Models\Address\Country;
use App\Models\Address\Zip;
use App\Models\Studio\StudioAddress as ModelStudioAddress;


class TeacherAddress
{
    /**
     * Handle the event.
     *
     * @param  StudioUpdate $event
     * @return void
     */
    public function handle(StudioUpdate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        if ($request->has('same_address_as_studio')) {

            $studio->deliveryAddress()->delete();
            return;
        }

        if ($request->has('teacher_packet_address')) {

            $newAddress = $request->get('teacher_packet_address');

            $deliveryAddress = $studio->deliveryAddress()->with('address')->first();

            $city = City::firstOrCreate(['name' => $newAddress['city']]);
            $country = Country::firstOrCreate(['name' => $newAddress['country']]);
            $zip = Zip::firstOrCreate(['name' => $newAddress['zip']]);

            if ($deliveryAddress) {

                $deliveryAddress->address->update([
                    'country_id' => $country->id,
                    'zip_id' => $zip->id,
                    'city_id' => $city->id,
                    'lat' => $newAddress['lat'],
                    'lng' => $newAddress['lng'],
                    'full_address' => $newAddress['full_address'],
                    'address' => $newAddress['address']
                ]);

            } else {

                $packetAddress = Address::create([
                    'country_id' => $country->id,
                    'zip_id' => $zip->id,
                    'city_id' => $city->id,
                    'lat' => $newAddress['lat'],
                    'lng' => $newAddress['lng'],
                    'full_address' => $newAddress['full_address'],
                    'address' => $newAddress['address']
                ]);

                $studio->addresses()->create([
                    'address_id' => $packetAddress->id,
                    'type' => ModelStudioAddress::DELIVERY_LOCATION_TYPE
                ]);
            }
        }
    }
}
