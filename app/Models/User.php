<?php

declare(strict_types=1);

namespace App\Models;

use RiderCore\Model;

class User extends Model
{
    protected $table = 'users';

    // Nunca incluir 'role' en $fillable para evitar Mass Assignment
    protected $fillable = [
        'name',
        'nickname',
        'email',
        'password',
        'motorcycle',
        'city',
    ];

    protected $hidden = [
        'password',
    ];
}
