<?php

namespace App\Events;

use App\Http\Requests\User\Performance\StoreRequest;
use App\Models\Performance\Performance;
use App\Models\Studio\Studio;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class PerformanceCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $performance;
    public $studio;

    /**
     * PerformanceCreate constructor.
     * @param StoreRequest $request
     * @param Performance $performance
     * @param Studio $studio
     */
    public function __construct(StoreRequest $request, Performance $performance, Studio $studio)
    {
        $this->request = $request;
        $this->performance = $performance;
        $this->studio = $studio;
    }
}
