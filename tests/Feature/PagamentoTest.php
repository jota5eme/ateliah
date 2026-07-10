<?php

namespace Tests\Feature;

use App\Models\Pagamento;
use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PagamentoTest extends TestCase
{
    use RefreshDatabase;

    private function funcionario(): User
    {
        return User::factory()->create(['nivel_acesso' => 'funcionario']);
    }

    public function test_registering_a_pagamento_reduces_valor_restante(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['valor_total' => 100, 'sinal_adiantamento' => 0, 'valor_restante' => 100]);

        $response = $this->actingAs($user)->post(route('trabalhos.pagamentos.store', $trabalho->id), [
            'valor' => 40,
            'forma_pagamento' => 'pix',
            'data_pagamento' => now()->format('Y-m-d'),
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('pagamentos', ['trabalho_id' => $trabalho->id, 'valor' => 40]);
        $this->assertEquals(60, $trabalho->fresh()->valor_restante);
    }

    public function test_cannot_register_pagamento_exceeding_valor_restante(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['valor_total' => 100, 'sinal_adiantamento' => 0, 'valor_restante' => 50]);

        $response = $this->actingAs($user)->post(route('trabalhos.pagamentos.store', $trabalho->id), [
            'valor' => 80,
            'forma_pagamento' => 'pix',
        ]);

        $response->assertSessionHasErrors('valor');
        $this->assertEquals(50, $trabalho->fresh()->valor_restante);
    }

    public function test_cannot_register_pagamento_on_cancelada_trabalho(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['status' => 'cancelada', 'valor_total' => 100, 'sinal_adiantamento' => 0, 'valor_restante' => 100]);

        $response = $this->actingAs($user)->post(route('trabalhos.pagamentos.store', $trabalho->id), [
            'valor' => 10,
            'forma_pagamento' => 'pix',
        ]);

        $response->assertSessionHas('error');
        $this->assertDatabaseMissing('pagamentos', ['trabalho_id' => $trabalho->id]);
    }

    public function test_deleting_a_pagamento_restores_valor_restante(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['valor_total' => 100, 'sinal_adiantamento' => 0, 'valor_restante' => 60]);
        $pagamento = Pagamento::factory()->create(['trabalho_id' => $trabalho->id, 'valor' => 40]);

        $response = $this->actingAs($user)->delete(route('trabalhos.pagamentos.destroy', [$trabalho->id, $pagamento->id]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('pagamentos', ['id' => $pagamento->id]);
        $this->assertEquals(100, $trabalho->fresh()->valor_restante);
    }

    public function test_creating_a_pagamento_outside_the_controller_still_updates_valor_restante(): void
    {
        // Regressão: só PagamentoController::store() lembrava de chamar
        // recalcularValorRestante(). Um Pagamento criado por qualquer outro
        // caminho (factory, seeder, tinker, importação futura) deixava
        // valor_restante desatualizado sem nenhum aviso — encontrado de
        // verdade em dado de dev. Agora o recálculo é automático via model
        // event no Pagamento, independente de quem cria a linha.
        $trabalho = Trabalho::factory()->create(['valor_total' => 100, 'sinal_adiantamento' => 0, 'valor_restante' => 100]);

        Pagamento::factory()->create(['trabalho_id' => $trabalho->id, 'valor' => 30]);

        $this->assertEquals(70, $trabalho->fresh()->valor_restante);
    }

    public function test_pagamentos_appear_on_trabalho_show_page(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create();
        Pagamento::factory()->create(['trabalho_id' => $trabalho->id, 'valor' => 55.50]);

        $response = $this->actingAs($user)->get(route('trabalhos.show', $trabalho->id));

        $response->assertOk();
        $response->assertSee('55,50');
    }
}
