<?php

namespace App\Http\Controllers\User;

use App\Events\PaymentCreate;
use App\Events\ReservationPerformances;
use App\Http\Requests\User\Event\ReservationPerformancesRequest;
use App\Http\Resources\Event\EventReservationResource;
use App\Models\Cost;
use App\Models\Event\Event;
use App\Models\Payment\Payment;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class EventReservationController extends Controller
{
    /**
     * @param Event $event
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index(Event $event)
    {
        return view('pages.profile.event.reservation', ['event' => new EventReservationResource($event)]);
    }

    /**
     * @param ReservationPerformancesRequest $request
     * @param Event $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(ReservationPerformancesRequest $request, Event $event)
    {
        $studio = Auth::user()->studio;

        $cost = Cost::getReservationPerformances('reservation_performances');

        $description = __('payment.reservation', [
            'event' => $event->location_name,
            'studio' => $studio->name,
            'slots' => $request->payment['performance_count']
        ]);

        $payment = $studio->payments()->create([
            'system_type' => $request->payment['system_type'],
            'payment_type' => Payment::RESERVATION,
            'amount' => $cost->amount,
            'status' => Payment::NEW,
            'description' => $description
        ]);

        event(new PaymentCreate($request->payment, $payment));
        event(new ReservationPerformances($payment, $event, $studio, $request));

        return back()->withInput();
    }
}
