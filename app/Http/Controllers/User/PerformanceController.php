<?php

namespace App\Http\Controllers\User;

use App\Events\PerformanceCreate;
use App\Events\PerformanceUpdate;
use App\Http\Requests\User\Performance\StoreRequest;
use App\Http\Requests\User\Performance\UpdateRequest;
use App\Http\Resources\Performance\PerformanceCreateResource;
use App\Http\Resources\Performance\PerformanceEditResource;
use App\Http\Resources\Performance\PerformancesResource;
use App\Models\Event\Event;
use App\Http\Controllers\Controller;
use App\Models\Performance\Performance;
use Illuminate\Support\Facades\Auth;

class PerformanceController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $performances = Auth::user()->studio->performances()->paginate();

        return view('pages.profile.user.performance.performances',
            ['performances' => PerformancesResource::collection($performances)]
        );
    }

    /**
     * @param Event $event
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create(Event $event)
    {
        return view('pages.profile.user.performance.create',
            ['performance' => new PerformanceCreateResource($event)]
        );
    }

    /**
     * @param StoreRequest $request
     * @param Event $event
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request, Event $event)
    {
        $studio = Auth::user()->studio;
        $data = $request->performance;

        $performance = $studio->performances()->create([
            'event_id' => $event->id,
            'name' => $data['name'],
            'division_id' => $data['division'],
            'category_id' => $data['category'],
            'extra_time_id' => isset($data['extra_time']) && (int)$data['extra_time'] ? $data['extra_time'] : null,
            'time' => (int)($data['run_time']['minutes'] * 60) + $data['run_time']['seconds']
        ]);

        event(new PerformanceCreate($request, $performance, $studio));

        return back()->withInput()->with('success', 'Performance Created');
    }

    /**
     * @param Performance $performance
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit(Performance $performance)
    {
        return view('pages.profile.user.performance.edit',
            ['performance' => new PerformanceEditResource($performance)]);
    }

    /**
     * @param UpdateRequest $request
     * @param Performance $performance
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request, Performance $performance)
    {
        $studio = Auth::user()->studio;
        $data = $request->performance;

        $performance->update([
            'name' => $data['name'],
            'division_id' => $data['division'],
            'category_id' => $data['category'],
            'extra_time_id' => isset($data['extra_time']) && (int)$data['extra_time'] ? $data['extra_time'] : null,
            'time' => (int)($data['run_time']['minutes'] * 60) + $data['run_time']['seconds']
        ]);

        event(new PerformanceUpdate($request, $performance, $studio));

        return back()->withInput()->with('success', 'Performance Updated');
    }
}
