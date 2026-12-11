<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Owner extends Model
{
    // Campos que podem ser preenchidos pelo formulário.
    protected $fillable = [
        'name',
        'cpf',
        'phone',
        'email',
    ];

    // Um proprietário pode ter vários veículos.
    public function vehicles()
    {
        return $this->hasMany(Vehicle::class);
    }
}