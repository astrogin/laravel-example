<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\Admin\ResetPasswordRequest;
use App\Models\Role;
use App\Models\User;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function index()
    {
        $admins = Role::where('name', Role::ADMIN)->firstOrFail()->users()->paginate();

        return view('pages.profile.admin.list', ['admins' => $admins]);
    }

    /**
     * @return \Illuminate\Contracts\View\Factory|\Illuminate\View\View
     */
    public function create()
    {
        return view('pages.profile.admin.create');
    }

    /**
     * @param User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function delete(User $user)
    {
        $user->delete();

        return back()->withInput()->with('success', 'User deleted');
    }

    /**
     * @param ResetPasswordRequest $request
     * @param User $user
     * @return \Illuminate\Http\RedirectResponse
     */
    public function resetPassword(ResetPasswordRequest $request, User $user)
    {
        $user->password = Hash::make($request->password);
        $user->save();

        return back()->withInput()->with('success', 'Password updated');
    }
}
