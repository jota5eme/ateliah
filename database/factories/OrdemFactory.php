<?php

namespace Database\Factories;

use App\Models\Client;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Ordem>
 */
class OrdemFactory extends Factory
{
    public function definition(): array
    {
        $valorTotal = fake()->randomFloat(2, 50, 2000);
        $sinal = fake()->randomElement([0, $valorTotal * 0.3, $valorTotal * 0.5]);

        return [
            'numero_os' => 'OS'.fake()->unique()->numerify('##########'),
            'client_id' => Client::factory(),
            'funcionario_id' => User::factory(),
            'data_abertura' => fake()->dateTimeBetween('-2 months', 'now'),
            'data_entrega_prevista' => fake()->dateTimeBetween('now', '+1 month'),
            'status' => fake()->randomElement([
                'aberta', 'em_andamento', 'aguardando_material', 'pronta_retirada', 'finalizada',
            ]),
            'valor_total' => $valorTotal,
            'sinal_adiantamento' => $sinal,
            'valor_restante' => $valorTotal - $sinal,
            'forma_pagamento' => fake()->randomElement(['dinheiro', 'pix', 'cartao_debito', 'cartao_credito', null]),
            'observacoes' => fake()->optional()->sentence(),
        ];
    }
}
