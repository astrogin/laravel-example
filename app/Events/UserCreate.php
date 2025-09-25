<?php

namespace App\Events;

use App\Models\Role;
use App\Models\User;
use Illuminate\Queue\SerializesModels;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Broadcasting\InteractsWithSockets;

class UserCreate
{
    use Dispatchable, InteractsWithSockets, SerializesModels;

    public $user;
    public $password;
    public $role;

    /**
     * UserCreate constructor.
     * @param User $user
     * @param string $password
     * @param Role $role
     */
    public function __construct(User $user, string $password, Role $role)
    {
        $this->user = $user;
        $this->password = $password;
        $this->role = $role;
    }
}
