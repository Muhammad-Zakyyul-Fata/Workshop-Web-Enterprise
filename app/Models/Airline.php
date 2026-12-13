<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Airline extends Model
{
    protected $table = 'airlines';

    protected $fillable = [
        'name',
        'code',
    ];

    public function flights()
    {
        return $this->hasMany(Flight::class, 'airline_id');
    }

    public function aircrafts()
    {
        return $this->hasMany(Aircraft::class, 'airline_id');
    }
}
