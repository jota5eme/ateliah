<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Peca;
use App\Models\Servico;
use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Database\Seeder;

class DevDataSeeder extends Seeder
{
    /**
     * Gera dados fake de desenvolvimento (clientes, funcionários e trabalhos
     * com peças e serviços).
     */
    public function run(): void
    {
        $funcionarios = User::factory()->count(3)->create();
        $clientes = Client::factory()->count(15)->create();

        Trabalho::factory()
            ->count(10)
            ->recycle($funcionarios)
            ->recycle($clientes)
            ->create()
            ->each(function (Trabalho $trabalho) {
                Peca::factory()
                    ->count(fake()->numberBetween(1, 3))
                    ->create(['trabalho_id' => $trabalho->id])
                    ->each(function (Peca $peca) {
                        Servico::factory()
                            ->count(fake()->numberBetween(1, 2))
                            ->create(['peca_id' => $peca->id]);
                    });
            });

        echo "Dados de desenvolvimento gerados: 3 funcionários, 15 clientes, 10 trabalhos com peças e serviços.\n";
    }
}
