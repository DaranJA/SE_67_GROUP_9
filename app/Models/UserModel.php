<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'Account';
    protected $primaryKey = 'idAccount';
    public $timestamps = false;

    protected $fillable = [
        'username', 'email', 'password', 'fname', 'lname', 'phonenumber', 'isAdmin', 'picture', 'description'
    ];

    protected $hidden = [
        'password',
    ];

    public function chef()
    {
        return $this->hasOne(Chef::class, 'idAccount', 'idAccount');
    }
    
    public function roles()
    {
        return $this->belongsToMany(Role::class, 'Role_Account', 'idAccount', 'idRole');
    }
}
