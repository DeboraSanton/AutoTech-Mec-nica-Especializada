<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Owner;
use App\Models\Vehicle;
use App\Models\ItemCatalogo;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cria o usuário administrador se ainda não existir.
        User::firstOrCreate(
            ['email' => 'admin@autotech.com'],
            [
                'name' => 'Administrador',
                'password' => 'AutoTech@2026',
            ]
        );

        // Cria proprietários fictícios.
        $owners = Owner::factory(2)->create();

        // Cria veículos vinculados aos proprietários.
        foreach ($owners as $owner) {
            Vehicle::factory()->create([
                'owner_id' => $owner->id,
            ]);
        }

        // Cria produtos e serviços fictícios.
        ItemCatalogo::factory(2)->create();

        ItemCatalogo::factory(2)->servico()->create();
    }
}