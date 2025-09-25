<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class CheckFreeReservationForEvent
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request $request
     * @param  \Closure $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {

        $studio = Auth::user()->studio;
        $event = $request->route()->parameter('event');

        $reservations = $event->reservations()->where('studio_id', $studio->id)->get();

        $reservedPerformances = 0;

        foreach ($reservations as $reservation) {

            $reservedPerformances = bcadd($reservation->performance_count, $reservedPerformances);
        }

        $createdPerformances = $studio->performances()->where('event_id', $event->id)->count();

        if ($createdPerformances < $reservedPerformances) {

            return $next($request);
        }

        return back()->withInput()->with('error', 'Reserved performances limit reached');
    }
}
