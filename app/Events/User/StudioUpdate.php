<?php

namespace App\Events\User;

use App\Http\Requests\User\Studio\UpdateRequest;
use App\Models\Studio\Studio;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class StudioUpdate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $studio;
    public $request;

    /**
     * StudioUpdate constructor.
     * @param Studio $studio
     * @param UpdateRequest $request
     */
    public function __construct(Studio $studio, UpdateRequest $request)
    {
        $this->studio = $studio;
        $this->request = $request;
    }
}
