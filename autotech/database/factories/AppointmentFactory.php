<?php

namespace Database\Factories;

use App\Models\Appointment;
use App\Models\Owner;
use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Factories\Factory;

class AppointmentFactory extends Factory
{
    protected $model = Appointment::class;

    public function definition(): array
    {
        $inicio = fake()->randomElement(['08:00:00', '10:00:00', '14:00:00']);

        return [
            'owner_id' => Owner::factory(),
            'vehicle_id' => function (array $attributes) {
                return Vehicle::factory()
                    ->create(['owner_id' => $attributes['owner_id']])
                    ->id;
            },
            'data_agendamento' => now()->addDays(3)->toDateString(),
            'hora_inicio' => $inicio,
            'hora_fim' => date('H:i:s', strtotime($inicio . ' + 1 hour')),
            'box' => 'Box 1',
            'previsao_entrega' => now()->addDays(3)->toDateString(),
            'valor_total' => 0,
            'status' => 'pendente',
            'observacoes' => fake()->sentence(),
        ];
    }
}