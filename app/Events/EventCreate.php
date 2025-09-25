<?php

namespace App\Events;

use App\Http\Requests\Admin\Event\StoreRequest;
use App\Models\Event\Event;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class EventCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $event;

    /**
     * EventCreate constructor.
     * @param StoreRequest $request
     * @param Event $event
     */
    public function __construct(StoreRequest $request, Event $event)
    {
        $this->request = $request;
        $this->event = $event;
    }
}
