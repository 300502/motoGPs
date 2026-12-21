<?php

declare(strict_types=1);

namespace App\Models;

use RiderCore\Model;

class Spot extends Model
{
    protected $table = 'spots';

    protected $fillable = [
        'user_id',
        'name',
        'category',
        'city',
        'address',
        'phone',
        'payment_methods',
        'description',
        'latitude',
        'longitude',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
