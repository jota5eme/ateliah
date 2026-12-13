<?php

namespace Database\Factories;

use App\Models\Trabalho;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Peca>
 */
class PecaFactory extends Factory
{
    public function definition(): array
    {
        return [
            'trabalho_id' => Trabalho::factory(),
            'tipo_peca' => fake()->randomElement(['vestido', 'calca', 'blusa', 'jaqueta', 'terno', 'saia', 'camisa', 'casaco', 'bermuda', 'moletom', 'outro']),
            'descricao_outro_peca' => null,
            'observacoes' => fake()->optional()->sentence(3),
        ];
    }
}
