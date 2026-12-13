<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aircraft extends Model
{
    protected $table = 'aircrafts';

    protected $fillable = [
        'airline_id',
        'name',
        'registration_number',
        'total_seats',
    ];

    public function airline()
    {
        return $this->belongsTo(Airline::class, 'airline_id');
    }

    public function flights()
    {
        return $this->hasMany(Flight::class, 'aircraft_id');
    }
}
