<?php

namespace App\Http\Controllers\Admin;

use App\Decorators\Request\Cost\UpdateRequestDecorator;
use App\Http\Resources\Costs\CostsResource;
use App\Models\Cost;
use App\Http\Controllers\Controller;

class CostController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $costs = Cost::with('name')->get();

        return view('pages.profile.admin.fee', ['costs' => new CostsResource($costs)]);
    }

    /**
     * @param UpdateRequestDecorator $decorator
     * @param Cost $cost
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequestDecorator $decorator, Cost $cost)
    {
        $request = $decorator->getRequest();

        $cost->updateAmountMany($request->costs);

        return back()->withInput()->with('success', 'Costs Updated');
    }
}
