<?php

namespace App\Events\User;

use App\Http\Requests\User\Studio\StoreRequest;
use App\Models\Studio\Studio;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class StudioCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $studio;
    public $request;

    /**
     * StudioCreate constructor.
     * @param Studio $studio
     * @param StoreRequest $request
     */
    public function __construct(Studio $studio, StoreRequest $request)
    {
        $this->studio = $studio;
        $this->request = $request;
    }
}
