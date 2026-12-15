<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ItemCatalogo extends Model
{
    use HasFactory;

    // Nome da tabela no banco de dados.
    protected $table = 'itens_catalogo';

    // Campos que podem ser preenchidos.
    protected $fillable = [
        'nome',
        'descricao',
        'tipo',
        'categoria',
        'preco',
        'status',
        'duracao_minutos',
        'estoque',
    ];
}