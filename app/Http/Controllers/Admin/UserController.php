<?php

namespace App\Http\Controllers\Admin;

use App\Events\UserCreate;
use App\Models\Role;
use App\Models\Studio\Studio;
use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * @param Studio $studio
     * @return \Illuminate\Http\RedirectResponse
     */
    public function createNewForStudio(Studio $studio)
    {

        $password = str_random(8);

        $person = $studio->staff()->firstOrFail();

        $user = User::create([
            'first_name' => $person->first_name,
            'last_name' => $person->last_name,
            'username' => $studio->email,
            'password' => Hash::make($password),
        ]);

        event(new UserCreate($user, $password, Role::getUserRole()));

        return back()->withInput()->with('success', 'User created for studio ' . $studio->name);
    }
}
