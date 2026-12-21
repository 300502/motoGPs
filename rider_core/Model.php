<?php

namespace RiderCore;

use Illuminate\Database\Eloquent\Model as EloquentModel;

abstract class Model extends EloquentModel
{
    // Hereda todas las funciones de Laravel Eloquent:
    // ::where(), ::find(), ::create(), ->hasMany(), ->belongsToMany(), etc.
}
