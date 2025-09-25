<?php

namespace App\Http\Controllers\User;

use App\Http\Resources\User\Event\EventResource;
use App\Models\Event\Event;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class EventController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $events = Event::with(['address',
            'reservations' => function ($query) {
                $query->where('studio_id', Auth::user()->studio->id);
            },
            'performances' => function ($query) {
                $query->where('studio_id', Auth::user()->studio->id);
            }
        ])->paginate();

        return view('pages.profile.event.event', ['events' => EventResource::collection($events)]);
    }
}
