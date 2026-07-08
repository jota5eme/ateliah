<?php

namespace Tests\Feature;

use App\Models\Pagamento;
use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecebimentoTest extends TestCase
{
    use RefreshDatabase;

    private function funcionario(): User
    {
        return User::factory()->create(['nivel_acesso' => 'funcionario']);
    }

    public function test_recebimentos_loads_for_authorized_user(): void
    {
        $user = $this->funcionario();

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
    }

    public function test_pagamento_do_mes_aparece_no_total_recebido(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create(['sinal_adiantamento' => 0]);
        Pagamento::factory()->create([
            'trabalho_id' => $trabalho->id,
            'valor' => 150,
            'data_pagamento' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
        $response->assertViewHas('recebidoNoMes', 150.0);
    }

    public function test_sinal_do_trabalho_conta_como_recebido(): void
    {
        $user = $this->funcionario();
        Trabalho::factory()->create([
            'sinal_adiantamento' => 80,
            'data_abertura' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
        $response->assertViewHas('recebidoNoMes', 80.0);
    }

    public function test_trabalho_com_saldo_pendente_aparece_na_lista(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create([
            'status' => 'em_producao',
            'valor_total' => 200,
            'valor_restante' => 120,
        ]);

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
        $response->assertSee($trabalho->client->name);
        $response->assertViewHas('totalPendente', 120.0);
    }

    public function test_cancelada_trabalho_nao_conta_como_pendente(): void
    {
        $user = $this->funcionario();
        Trabalho::factory()->create([
            'status' => 'cancelada',
            'valor_total' => 200,
            'valor_restante' => 200,
        ]);

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
        $response->assertViewHas('totalPendente', 0.0);
    }

    public function test_trabalho_pendente_com_entrega_no_mes_aparece_em_a_receber(): void
    {
        $user = $this->funcionario();
        Trabalho::factory()->create([
            'status' => 'em_producao',
            'valor_total' => 200,
            'valor_restante' => 90,
            'data_entrega_prevista' => now(),
        ]);

        $response = $this->actingAs($user)->get(route('recebimentos.index'));

        $response->assertOk();
        $response->assertViewHas('aReceberNoMes', 90.0);
    }

    public function test_guest_cannot_access_recebimentos(): void
    {
        $response = $this->get(route('recebimentos.index'));

        $response->assertRedirect(route('login'));
    }
}
