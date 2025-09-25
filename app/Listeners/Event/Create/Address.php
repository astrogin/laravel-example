<?php

namespace App\Listeners\Event\Create;

use App\Events\EventCreate;
use App\Models\Address\City;
use App\Models\Address\Country;
use App\Models\Address\Zip;
use App\Models\Address\Address as AddressModel;
use App\Models\Event\EventAddress;

class Address
{
    /**
     * Handle the event.
     *
     * @param  EventCreate $event
     * @return void
     */
    public function handle(EventCreate $event)
    {
        $request = $event->request;
        $event = $event->event;

        if ($request->has('event_address')) {

            $address = $request->get('event_address');

            $city = City::firstOrCreate(['name' => $address['city']]);
            $country = Country::firstOrCreate(['name' => $address['country']]);
            $zip = Zip::firstOrCreate(['name' => $address['zip']]);

            $newAddress = AddressModel::create([
                'country_id' => $country->id,
                'zip_id' => $zip->id,
                'city_id' => $city->id,
                'lat' => $address['lat'],
                'lng' => $address['lng'],
                'full_address' => $address['full_address'],
                'address' => $address['address']
            ]);

            EventAddress::create([
                'event_id' => $event->id,
                'address_id' => $newAddress->id,
            ]);
        }
    }
}
