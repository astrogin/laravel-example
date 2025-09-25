<?php

namespace App\Events;

use App\Http\Requests\Admin\Event\UpdateRequest;
use App\Models\Event\Event;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class EventUpdate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $event;

    public function __construct(UpdateRequest $request, Event $event)
    {
        $this->request = $request;
        $this->event = $event;
    }
}
