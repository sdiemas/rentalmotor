<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
    'name',
    'email',
    'password',
    'role',
    'no_telepon', // ← tambahkan
];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    public function motors()
{
    return $this->hasMany(\App\Models\Motor::class, 'users_id', 'id');
}

public function penyewaan()
{
    return $this->hasMany(\App\Models\Penyewaan::class, 'penyewa_id', 'id');
}

}
