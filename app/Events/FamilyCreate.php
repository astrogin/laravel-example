<?php

namespace App\Events;

use App\Http\Requests\Student\StoreFamilyRequest;
use App\Models\Student\StudentFamily;
use App\Models\Studio\Studio;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class FamilyCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $request;
    public $family;
    public $studio;

    /**
     * FamilyCreate constructor.
     * @param StoreFamilyRequest $request
     * @param StudentFamily $family
     * @param Studio $studio
     */
    public function __construct(StoreFamilyRequest $request, StudentFamily $family, Studio $studio)
    {
        $this->request = $request;
        $this->family = $family;
        $this->studio = $studio;
    }
}
