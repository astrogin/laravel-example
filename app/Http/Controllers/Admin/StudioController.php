<?php

namespace App\Http\Controllers\Admin;

use App\Events\StudioCreate;
use App\Events\StudioUpdate;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\Studio\StoreRequest;
use App\Http\Requests\Admin\Studio\UpdateRequest;
use App\Models\Studio\Studio;
use App\Models\Studio\StudioAddress;
use App\Models\Studio\StudioStaff;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Input;

class StudioController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $studios = Studio::with([
            'staff' => function ($query) {
                $query->where('studio_staffs.position', StudioStaff::OWNER);
            },
            'localAddress' => function ($query) {

                $query->with(['address' => function ($query) {

                    $query->with('zip', 'country', 'city');
                }]);
            }])->paginate();

        return view('pages.profile.studio.studios', ['studios' => $studios]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('pages.profile.studio.create', ['route' => route('admin.studios.store')]);
    }

    /**
     * @param StoreRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(StoreRequest $request)
    {
        $transaction = new Studio();

        $transaction->getConnection()->transaction(function () use ($request) {

            $studio = Studio::create([
                'name' => $request->studio_name,
                'email' => $request->studio_email,
                'contacts' => $request->contacts,
                'critiques_file_link' => $request->critiques_link,
                'letter_code' => $request->studio_letter_code,
                'music_locked' => filter_var($request->get('music_locked'), FILTER_VALIDATE_BOOLEAN),
                'payment_locked' => filter_var($request->get('payment_locked'), FILTER_VALIDATE_BOOLEAN),
            ]);

            $studio->user->update([
                'banned' => (bool)$request->studio_locked ?? false
            ]);

            event(new StudioCreate($studio, $request));
        });

        return back()->withInput()->with('success', 'Studio Created');
    }

    /**
     * @param Studio $studio
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function show(Studio $studio)
    {
        $studio = $studio->load(['staff', 'freeEntry', 'mediaFee', 'certificates', 'rebate', 'voucher', 'user',

            'localAddress' => function ($query) {

                $query->with(['address' => function ($query) {

                    $query->with('zip', 'country', 'city');
                }]);
            },
            'deliveryAddress' => function ($query) {

                $query->with(['address' => function ($query) {

                    $query->with('zip', 'country', 'city');
                }]);
            },
        ]);

        return view('pages.profile.studio.edit',
            ['studio' => $studio, 'route' => route('admin.studios.edit', ['studio' => $studio->id])]);
    }

    /**
     * @param UpdateRequest $request
     * @param Studio $studio
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request, Studio $studio)
    {
        $studio->getConnection()->transaction(function () use ($studio, $request) {

            $studio->update([
                'name' => $request->studio_name,
                'email' => $request->studio_email,
                'contacts' => $request->contacts,
                'letter_code' => $request->studio_letter_code,
                'critiques_file_link' => $request->critiques_link,
                'music_locked' => (bool)$request->music_locked  ?? $studio->music_locked,
                'payment_locked' => (bool)$request->payment_locked  ?? $studio->payment_locked,
            ]);

            $studio->user->update([
                'banned' => (bool)$request->studio_locked ?? $studio->user->banned
            ]);

            event(new StudioUpdate($studio, $request));

        });

        return back()->withInput()->with('success', 'Studio updated');
    }

    /**
     * @param Studio $studio
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(Studio $studio)
    {
        $studio->delete();

        return back()->withInput()->with('success', 'Studio deleted');
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function search(Request $request)
    {
        $studios = Studio::where('name', 'like', '%' . $request->search . '%')
            ->orWhere('email', 'like', '%' . $request->search . '%')->with([
                'staff' => function ($query) {
                    $query->where('studio_staffs.position', StudioStaff::OWNER);
                },
                'addresses' => function ($query) {
                    $query->where('studio_addresses.type', StudioAddress::STUDIO_LOCATION_TYPE)->with('address');
                }])->paginate()->appends(Input::except('page'));

        return view('pages.profile.studio.studios', ['studios' => $studios]);
    }
}
