<?php

namespace App\Events;

use App\Models\Event\Event;
use App\Models\Payment\Payment;
use App\Models\Studio\Studio;
use Illuminate\Http\Request;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class ReservationPerformances
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $payment;
    public $event;
    public $studio;
    public $request;

    /**
     * ReservationPerformances constructor.
     * @param Payment $payment
     * @param Event $event
     * @param Studio $studio
     * @param Request $request
     */
    public function __construct(Payment $payment, Event $event, Studio $studio, Request $request)
    {
        $this->payment = $payment;
        $this->event = $event;
        $this->studio = $studio;
        $this->request = $request;
    }
}
