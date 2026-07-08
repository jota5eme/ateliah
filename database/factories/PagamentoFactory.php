<?php

namespace Database\Factories;

use App\Models\Trabalho;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Pagamento>
 */
class PagamentoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trabalho_id' => Trabalho::factory(),
            'valor' => fake()->randomFloat(2, 10, 200),
            'forma_pagamento' => fake()->randomElement(['dinheiro', 'cartao_debito', 'cartao_credito', 'pix', 'transferencia']),
            'data_pagamento' => fake()->dateTimeBetween('-1 month', 'now'),
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}
