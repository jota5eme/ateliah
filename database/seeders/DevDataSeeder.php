<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\ItemServico;
use App\Models\Ordem;
use App\Models\User;
use Illuminate\Database\Seeder;

class DevDataSeeder extends Seeder
{
    /**
     * Gera dados fake de desenvolvimento (clientes, funcionários e ordens de serviço com itens).
     */
    public function run(): void
    {
        $funcionarios = User::factory()->count(3)->create();
        $clientes = Client::factory()->count(15)->create();

        Ordem::factory()
            ->count(10)
            ->recycle($funcionarios)
            ->recycle($clientes)
            ->create()
            ->each(function (Ordem $ordem) {
                ItemServico::factory()
                    ->count(fake()->numberBetween(1, 3))
                    ->create(['ordem_id' => $ordem->id]);
            });

        echo "Dados de desenvolvimento gerados: 3 funcionários, 15 clientes, 10 ordens de serviço.\n";
    }
}
