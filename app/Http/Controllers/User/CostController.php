<?php

namespace App\Http\Controllers\User;

use App\Http\Resources\Costs\CostsResource;
use App\Models\Cost;
use App\Http\Controllers\Controller;

class CostController extends Controller
{
    public function index()
    {
        $costs = Cost::with('name')->get();

        return view('pages.profile.user.cost.costs', ['costs' => new CostsResource($costs)]);
    }
}
