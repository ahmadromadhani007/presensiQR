<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $table = 'users';
    protected $primaryKey = 'id_user'; // Sesuai ERD

    protected $fillable = [
        'nim_nidn',
        'nama_lengkap',
        'email',
        'password',
        'role',
        'device_id',
    ];

    protected $hidden = [
        'password',
    ];
}
