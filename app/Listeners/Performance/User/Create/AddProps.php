<?php

namespace App\Listeners\Performance\User\Create;

use App\Events\PerformanceCreate;

class AddProps
{
    /**
     * Handle the event.
     *
     * @param  PerformanceCreate $event
     * @return void
     */
    public function handle(PerformanceCreate $event)
    {
        $request = $event->request->performance;

        if (isset($request['props']) && (bool)$request['props']['necessary']) {

            $event->performance->props()->create([
                'description' => $request['props']['description'],
                'set_up_time' => (int)($request['props']['set_up']['minutes'] * 60) + $request['props']['set_up']['seconds'],
                'take_down_time' => (int)($request['props']['down']['minutes'] * 60) + $request['props']['down']['seconds']
            ]);
        }
    }
}
