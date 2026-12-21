<?php

declare(strict_types=1);

namespace App\Models;

use RiderCore\Model;

class RoadAlert extends Model
{
    protected $table = 'road_alerts';

    protected $fillable = [
        'user_id',
        'type',
        'description',
        'latitude',
        'longitude',
        'confirmations',
        'status',
        'expires_at',
    ];

    protected $casts = [
        'latitude'      => 'float',
        'longitude'     => 'float',
        'confirmations' => 'integer',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
