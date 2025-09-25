<?php

namespace App\Listeners\Event\Update;

use App\Events\EventUpdate;
use App\Models\Address\City;
use App\Models\Address\Country;
use App\Models\Address\Zip;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class Address
{
    /**
     * Handle the event.
     *
     * @param  EventUpdate $event
     * @return void
     */
    public function handle(EventUpdate $event)
    {
        $request = $event->request;
        $event = $event->event;

        if ($request->has('event_address')) {

            $address = $request->get('event_address');

            $city = City::firstOrCreate(['name' => $address['city']]);
            $country = Country::firstOrCreate(['name' => $address['country']]);
            $zip = Zip::firstOrCreate(['name' => $address['zip']]);

            $event->address->address->update([
                'country_id' => $country->id,
                'zip_id' => $zip->id,
                'city_id' => $city->id,
                'lat' => $address['lat'],
                'lng' => $address['lng'],
                'full_address' => $address['full_address'],
                'address' => $address['address']
            ]);
        }
    }
}
