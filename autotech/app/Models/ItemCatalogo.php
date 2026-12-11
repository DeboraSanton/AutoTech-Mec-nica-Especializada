<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ItemCatalogo extends Model
{
    protected $table = 'itens_catalogo';

    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'status',
        'duracao_minutos',
        'estoque'
    ];
}