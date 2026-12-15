<?php

namespace Database\Factories;

use App\Models\ItemCatalogo;
use Illuminate\Database\Eloquent\Factories\Factory;

class ItemCatalogoFactory extends Factory
{
    protected $model = ItemCatalogo::class;

    public function definition(): array
    {
        return [
            'nome' => fake()->randomElement([
                'Filtro de óleo',
                'Pastilha de freio',
                'Bateria automotiva',
            ]),
            'descricao' => fake()->sentence(),
            'tipo' => 'produto',
            'categoria' => 'Peças',
            'preco' => fake()->randomFloat(2, 30, 900),
            'status' => true,
            'duracao_minutos' => null,
            'estoque' => fake()->numberBetween(5, 50),
        ];
    }

    public function servico(): static
    {
        return $this->state(fn (array $attributes) => [
            'nome' => fake()->randomElement([
                'Troca de óleo',
                'Alinhamento',
                'Revisão geral',
            ]),
            'tipo' => 'servico',
            'categoria' => 'Manutenção',
            'duracao_minutos' => fake()->numberBetween(30, 120),
            'estoque' => null,
        ]);
    }
}