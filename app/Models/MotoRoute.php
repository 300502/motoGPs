<?php

declare(strict_types=1);

namespace App\Models;

use RiderCore\Model;

class MotoRoute extends Model
{
    protected $table = 'moto_routes';

    protected $fillable = [
        'user_id',
        'title',
        'origin',
        'destination',
        'distance_km',
        'difficulty',
        'description',
        'dest_latitude',
        'dest_longitude',
    ];

    protected $casts = [
        'distance_km'    => 'float',
        'dest_latitude'  => 'float',
        'dest_longitude' => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
