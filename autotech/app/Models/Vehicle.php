<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vehicle extends Model
{
    // Campos que podem ser preenchidos pelo formulário.
    protected $fillable = [
        'owner_id',
        'plate',
        'brand',
        'model',
        'year',
        'mileage',
    ];

    // Um veículo pertence a um proprietário.
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    public function appointments()
{
    return $this->hasMany(Appointment::class);
}
}