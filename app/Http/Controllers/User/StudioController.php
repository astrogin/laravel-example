<?php

namespace App\Http\Controllers\User;

use App\Events\User\StudioCreate;
use App\Events\User\StudioUpdate;
use App\Http\Requests\User\Studio\StoreRequest;
use App\Http\Requests\User\Studio\UpdateRequest;
use App\Models\Studio\Studio;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class StudioController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('pages.profile.studio.create', ['route' => route('user.studio.store')]);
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
                'letter_code' => $request->studio_letter_code
            ]);

            event(new StudioCreate($studio, $request));
        });

        return back()->withInput()->with('success', 'Studio data sent on verification.');
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function edit()
    {
        $studio = Auth::user()->studio()->with(['staff', 'freeEntry', 'mediaFee', 'certificates', 'rebate', 'voucher', 'user',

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
        ])->firstOrFail();

        return view('pages.profile.studio.edit', ['studio' => $studio, 'route' => route('user.studio.update')]);
    }

    /**
     * @param UpdateRequest $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(UpdateRequest $request)
    {
        $studio = Auth::user()->studio;

        $studio->getConnection()->transaction(function () use ($studio, $request) {

            $studio->update([
                'name' => $request->studio_name,
                'email' => $request->studio_email,
                'contacts' => $request->contacts,
                'letter_code' => $request->studio_letter_code,
            ]);

            event(new StudioUpdate($studio, $request));

        });

        return back()->withInput()->with('success', 'Studio updated');
    }
}
