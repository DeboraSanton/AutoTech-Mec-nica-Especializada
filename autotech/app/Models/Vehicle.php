<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Vehicle extends Model
{
    use HasFactory;

    // Campos que podem ser preenchidos.
    protected $fillable = [
        'owner_id',
        'plate',
        'brand',
        'model',
        'year',
        'mileage',
    ];

    // O veículo pertence a um proprietário.
    public function owner()
    {
        return $this->belongsTo(Owner::class);
    }

    // Um veículo pode ter vários agendamentos.
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }
}