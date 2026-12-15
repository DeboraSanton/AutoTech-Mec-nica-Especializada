<?php

namespace Database\Factories;

use App\Models\Vehicle;
use App\Models\Owner;
use Illuminate\Database\Eloquent\Factories\Factory;

class VehicleFactory extends Factory
{
    protected $model = Vehicle::class;

    public function definition(): array
    {
        return [
            'owner_id' => Owner::factory(),
            'plate' => strtoupper(fake()->unique()->bothify('???#?##')),
            'brand' => fake()->randomElement(['Toyota', 'Honda', 'Volkswagen', 'Fiat']),
            'model' => fake()->randomElement(['Corolla', 'Civic', 'Gol', 'Argo']),
            'year' => fake()->numberBetween(2015, 2026),
            'mileage' => fake()->numberBetween(1000, 150000),
        ];
    }
}