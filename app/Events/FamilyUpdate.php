<?php

namespace App\Events;

use App\Http\Requests\Student\UpdateFamilyRequest;
use App\Models\Student\StudentFamily;
use App\Models\Studio\Studio;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class FamilyUpdate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $family;
    public $studio;

    /**
     * FamilyUpdate constructor.
     * @param UpdateFamilyRequest $request
     * @param StudentFamily $family
     * @param Studio $studio
     */
    public function __construct(UpdateFamilyRequest $request, StudentFamily $family, Studio $studio)
    {
        $this->request = $request;
        $this->family = $family;
        $this->studio = $studio;
    }
}
