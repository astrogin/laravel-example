<?php

namespace App\Http\Controllers\Admin;

use App\Events\EventCreate;
use App\Events\EventUpdate;
use App\Http\Requests\Admin\Event\StoreRequest;
use App\Http\Requests\Admin\Event\UpdateRequest;
use App\Http\Resources\Event\EventResource;
use App\Models\Event\Event;
use App\Models\Event\EventManager;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Input;

class EventController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $events = Event::with('address')->paginate();

        return view('pages.profile.event.event', ['events' => EventResource::collection($events)]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        $managers = EventManager::all();

        return view('pages.profile.event.create', ['managers' => $managers]);
    }

    /**
     * @param StoreRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request)
    {
        $eventManager = EventManager::firstOrCreate([
            'name' => $request->event['manager']['name'],
            'email' => $request->event['manager']['email'],
            'phone' => $request->event['manager']['phone']
        ]);

        $event = Event::create([
            'event_manager_id' => $eventManager->id,
            'location_name' => $request->event['location_name'],
            'student_solos_count' => $request->event['student_solos_count'],
            'finals' => isset($request->event['finals']) ? 1 : 0,
            'max_performances_count' => $request->event['max_performances_count'],
            'start_date' => $request->event['start_date'],
            'end_date' => $request->event['end_date'],
        ]);

        event(new EventCreate($request, $event));

        return back()->withInput()->with('success', 'Event created');
    }

    /**
     * @param Event $event
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Event $event)
    {
        $managers = EventManager::all();

        $event = $event->load('manager', 'address');

        return view('pages.profile.event.edit', ['managers' => $managers, 'event' => new EventResource($event)]);
    }

    /**
     * @param UpdateRequest $request
     * @param Event $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request, Event $event)
    {
        $event->update([
            'location_name' => $request->event['location_name'],
            'student_solos_count' => $request->event['student_solos_count'],
            'finals' => isset($request->event['finals']) ? 1 : 0,
            'max_performances_count' => $request->event['max_performances_count'],
            'start_date' => $request->event['start_date'],
            'end_date' => $request->event['end_date'],

        ]);

        event(new EventUpdate($request, $event));

        return back()->withInput()->with('success', 'Event Updated');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function search(Request $request)
    {
        $events = Event::with('addresses')
            ->where('location_name', 'like', '%' . $request->search . '%')
            ->byStudio($request->studio_id)->paginate()->appends(Input::except('page'));

        return view('pages.profile.event.event', ['events' => $events]);
    }
}
