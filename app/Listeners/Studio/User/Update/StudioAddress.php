<?php

namespace App\Listeners\Studio\User\Update;

use App\Events\User\StudioUpdate;
use App\Models\Address\City;
use App\Models\Address\Country;
use App\Models\Address\Zip;

class StudioAddress
{
    /**
     * Handle the event.
     *
     * @param  StudioUpdate  $event
     * @return void
     */
    public function handle(StudioUpdate $event)
    {
        $request = $event->request;
        $studio = $event->studio;

        if ($request->has('main_studio_address')) {

            $newStudio = $request->get('main_studio_address');

            $localAddress = $studio->localAddress()->with('address')->firstOrFail()->address;

            $city = City::firstOrCreate(['name' => $newStudio['city']]);
            $country = Country::firstOrCreate(['name' => $newStudio['country']]);
            $zip = Zip::firstOrCreate(['name' => $newStudio['zip']]);

            $localAddress->update([
                'country_id' => $country->id,
                'zip_id' => $zip->id,
                'city_id' => $city->id,
                'lat' => $newStudio['lat'],
                'lng' => $newStudio['lng'],
                'full_address' => $newStudio['full_address'],
                'address' => $newStudio['address']
            ]);
        }
    }
}
