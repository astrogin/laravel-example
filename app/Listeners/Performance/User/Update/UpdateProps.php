<?php

namespace App\Listeners\Performance\User\Update;

use App\Events\PerformanceUpdate;

class UpdateProps
{
    /**
     * Handle the event.
     *
     * @param  PerformanceUpdate $event
     * @return void
     */
    public function handle(PerformanceUpdate $event)
    {
        $request = $event->request->performance;

        if (isset($request['props']) && (bool)$request['props']['necessary']) {

            $props = $event->performance->props()->first();

            if ($props) {

                $props->description = $request['props']['description'];
                $props->set_up_time = (int)($request['props']['set_up']['minutes'] * 60) + $request['props']['set_up']['seconds'];
                $props->take_down_time = (int)($request['props']['down']['minutes'] * 60) + $request['props']['down']['seconds'];

                $props->save();

            } else {

                $event->performance->props()->create([
                    'description' => $request['props']['description'],
                    'set_up_time' => (int)($request['props']['set_up']['minutes'] * 60) + $request['props']['set_up']['seconds'],
                    'take_down_time' => (int)($request['props']['down']['minutes'] * 60) + $request['props']['down']['seconds']
                ]);

            }
        }

        if (isset($request['props']) && !(bool)$request['props']['necessary']) {

            $event->performance->props()->delete();
        }
    }
}
