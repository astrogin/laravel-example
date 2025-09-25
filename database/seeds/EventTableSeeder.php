<?php

use Illuminate\Database\Seeder;

class EventTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        for ($i = 0; $i < 10; $i++) {

            \App\Models\Event\EventManager::create([
                'name' => 'test Event manager',
                'phone' => '12312123123',
                'email' => 'eventManager@example.com' . $i
            ]);

        }

        $event = \App\Models\Event\Event::create([
            'event_manager_id' => 1,
            'location_name' => 'Test location event',
            'student_solos_count' => 2,
            'finals' => 1,
            'max_performances_count' => 440,
            'start_date' => '03-03-2020',
            'end_date' => '03-27-2020'
        ]);

        \App\Models\Event\EventAddress::create([
            'address_id' => 1,
            'event_id' => $event->id,
        ]);

        $event->reservations()->createMany([
            ['studio_id' => 1, 'performance_count' => 22],
            ['studio_id' => 2, 'performance_count' => 12],
        ]);

        $e2 = \App\Models\Event\Event::create([
            'event_manager_id' => 1,
            'location_name' => 'Test location event',
            'student_solos_count' => 2,
            'finals' => 1,
            'max_performances_count' => 440,
            'start_date' => '03-03-2020',
            'end_date' => '03-27-2020'
        ]);

        \App\Models\Event\EventAddress::create([
            'address_id' => 1,
            'event_id' => $e2->id,
        ]);

        $e3 = \App\Models\Event\Event::create([
            'event_manager_id' => 1,
            'location_name' => 'Test location event',
            'student_solos_count' => 2,
            'finals' => 1,
            'max_performances_count' => 440,
            'start_date' => '03-03-2018',
            'end_date' => '03-27-2018'
        ]);

        \App\Models\Event\EventAddress::create([
            'address_id' => 1,
            'event_id' => $e3->id,
        ]);
    }
}
