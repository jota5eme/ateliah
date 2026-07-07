<?php

namespace Database\Factories;

use App\Models\Ordem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ItemServico>
 */
class ItemServicoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'ordem_id' => Ordem::factory(),
            'descricao' => fake()->randomElement([
                'Ajuste de barra de calça',
                'Confecção de vestido sob medida',
                'Reparo de zíper',
                'Customização de jaqueta',
                'Ajuste de cintura',
            ]),
            'tipo_servico' => fake()->randomElement(['ajuste', 'confeccao', 'reparo', 'customizacao', 'outro']),
            'quantidade' => fake()->numberBetween(1, 3),
            'valor_unitario' => fake()->randomFloat(2, 20, 500),
            'medidas' => fake()->optional()->sentence(3),
        ];
    }
}
