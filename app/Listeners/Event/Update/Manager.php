<?php

namespace App\Listeners\Event\Update;

use App\Events\EventUpdate;
use App\Models\Event\EventManager;

class Manager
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
        $eventData = $request->get('event');

        if (isset($eventData['manager'])) {

            $manager = $eventData['manager'];

            if (isset($manager['new'])) {

                $eventManager = EventManager::firstOrCreate([
                    'name' => $manager['name'],
                    'email' => $manager['email'],
                    'phone' => $manager['phone']
                ]);

                $event->event_manager_id = $eventManager->id;
                $event->save();

            } else {

                $event->manager()->update([
                    'name' => $manager['name'],
                    'email' => $manager['email'],
                    'phone' => $manager['phone']
                ]);

            }

        }
    }
}
