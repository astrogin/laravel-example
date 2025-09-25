<?php

namespace App\Events;

use App\Http\Requests\User\Performance\UpdateRequest;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;
use App\Models\Performance\Performance;
use App\Models\Studio\Studio;

class PerformanceUpdate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $performance;
    public $studio;

    /**
     * PerformanceUpdate constructor.
     * @param UpdateRequest $request
     * @param Performance $performance
     * @param Studio $studio
     */
    public function __construct(UpdateRequest $request, Performance $performance, Studio $studio)
    {
        $this->request = $request;
        $this->performance = $performance;
        $this->studio = $studio;
    }
}
