<?php

namespace Database\Factories;

use App\Models\Peca;
use App\Models\TipoServico;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Servico>
 */
class ServicoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'peca_id' => Peca::factory(),
            'tipo_servico_id' => TipoServico::inRandomOrder()->value('id') ?? TipoServico::factory(),
            'valor' => fake()->randomFloat(2, 20, 500),
            'medidas' => fake()->optional()->sentence(3),
        ];
    }
}
