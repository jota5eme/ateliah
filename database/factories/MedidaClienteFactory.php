<?php

namespace Database\Factories;

use App\Models\Client;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\MedidaCliente>
 */
class MedidaClienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'client_id' => Client::factory(),
            'nome_medida' => fake()->randomElement(['Cintura', 'Busto', 'Quadril', 'Comprimento de manga', 'Barra padrão']),
            'valor' => fake()->numberBetween(30, 110).'cm',
        ];
    }
}
