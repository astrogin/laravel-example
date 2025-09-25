<?php

namespace App\Models;

use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable implements MustVerifyEmail
{
    use Notifiable;
    use SoftDeletes;

    const GENDER = ['male', 'female', 'other', 'hide'];

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'middle_name',
        'username',
        'banned',
        'email_verified_at',
        'password',
    ];

    protected $appends = ['email'];

    /**
     * The attributes that should be hidden for arrays.
     *
     * @var array
     */
    protected $hidden = [
        'password', 'remember_token',
    ];

    /**
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function roles()
    {
        return $this->belongsToMany('App\Models\Role', 'user_role');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function emails()
    {
        return $this->hasMany('App\Models\Email');
    }

    /**
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function studio()
    {
        return $this->hasOne('App\Models\Studio\Studio');
    }

    /**
     * @return bool
     */
    public function isAdmin()
    {
        $roles = $this->roles()->pluck('name')->toArray();

        if (in_array('admin', $roles)) {

            return true;
        }

        return false;
    }

    /**
     * @return bool
     */
    public function isUser()
    {
        $roles = $this->roles()->pluck('name')->toArray();

        if (in_array('user', $roles)) {

            return true;
        }

        return false;
    }

    /**
     * @return mixed
     */
    public function getEmailAttribute()
    {
        return $this->username;
    }

    /**
     * @return mixed
     */
    public function getEmailForPasswordReset()
    {
        return $this->username;
    }
}
