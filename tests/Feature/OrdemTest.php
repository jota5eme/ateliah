<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Ordem;
use App\Models\TipoServico;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OrdemTest extends TestCase
{
    use RefreshDatabase;

    private function funcionario(): User
    {
        return User::factory()->create(['nivel_acesso' => 'funcionario']);
    }

    public function test_authorized_user_can_create_ordem_with_itens(): void
    {
        $user = $this->funcionario();
        $client = Client::factory()->create();
        $tipoServico = TipoServico::factory()->create();

        $response = $this->actingAs($user)->post('/ordens_servicos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'valor_total' => 150.00,
            'sinal_adiantamento' => 50.00,
            'forma_pagamento' => 'pix',
            'itens' => [
                ['descricao' => 'Ajuste de calça', 'tipo_servico_id' => $tipoServico->id, 'quantidade' => 1, 'valor_unitario' => 150.00],
            ],
        ]);

        $response->assertRedirect(route('ordens_servicos.index'));
        $this->assertDatabaseHas('ordens', ['client_id' => $client->id, 'valor_restante' => 100.00]);
        $this->assertDatabaseHas('itemservicos', ['descricao' => 'Ajuste de calça']);
    }

    public function test_show_page_displays_ordem_details(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create();

        $response = $this->actingAs($user)->get("/ordens_servicos/{$ordem->id}");

        $response->assertOk();
        $response->assertSee($ordem->numero_os);
    }

    public function test_pdf_download_returns_a_pdf(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create();

        $response = $this->actingAs($user)->get(route('ordens_servicos.pdf', $ordem->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_authorized_user_can_update_ordem_status(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create(['status' => 'pronta_retirada']);

        $response = $this->actingAs($user)->patch("/ordens_servicos/{$ordem->id}", [
            'status' => 'finalizada',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ordens', ['id' => $ordem->id, 'status' => 'finalizada']);
        $this->assertNotNull($ordem->fresh()->data_finalizacao);
    }

    public function test_cancelling_an_ordem_registers_data_cancelamento(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create(['status' => 'aberta']);

        $response = $this->actingAs($user)->patch("/ordens_servicos/{$ordem->id}", [
            'status' => 'cancelada',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ordens', ['id' => $ordem->id, 'status' => 'cancelada']);
        $this->assertNotNull($ordem->fresh()->data_cancelamento);
    }

    public function test_cannot_view_edit_form_of_finalizada_ordem(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create(['status' => 'finalizada']);

        $response = $this->actingAs($user)->get(route('ordens_servicos.editar_ordem', $ordem->id));

        $response->assertRedirect(route('ordens_servicos.index'));
        $response->assertSessionHas('error');
    }

    public function test_cannot_update_a_cancelada_ordem(): void
    {
        $user = $this->funcionario();
        $tipoServico = TipoServico::factory()->create();
        $ordem = Ordem::factory()->create(['status' => 'cancelada', 'observacoes' => 'original']);
        $item = \App\Models\ItemServico::factory()->create(['ordem_id' => $ordem->id, 'tipo_servico_id' => $tipoServico->id]);

        $response = $this->actingAs($user)->put("/ordens_servicos/{$ordem->id}", [
            'client_id' => $ordem->client_id,
            'data_abertura' => $ordem->data_abertura->format('Y-m-d'),
            'data_entrega_prevista' => $ordem->data_entrega_prevista->format('Y-m-d'),
            'status' => 'aberta',
            'funcionario_id' => $ordem->funcionario_id,
            'valor_total' => $ordem->valor_total,
            'observacoes' => 'tentativa de alterar',
            'itens' => [
                ['id' => $item->id, 'descricao' => $item->descricao, 'tipo_servico_id' => $tipoServico->id, 'quantidade' => 1, 'valor_unitario' => 10],
            ],
        ]);

        $response->assertRedirect(route('ordens_servicos.index'));
        $response->assertSessionHas('error');
        $this->assertDatabaseHas('ordens', ['id' => $ordem->id, 'observacoes' => 'original']);
    }

    public function test_deleting_an_ordem_removes_it_and_its_itens(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create();
        $item = \App\Models\ItemServico::factory()->create(['ordem_id' => $ordem->id]);

        $response = $this->actingAs($user)->delete("/ordens_servicos/excluir_ordem/{$ordem->id}");

        $response->assertRedirect(route('ordens_servicos.index'));
        $this->assertSoftDeleted('ordens', ['id' => $ordem->id]);
        $this->assertSoftDeleted('itemservicos', ['id' => $item->id]);
    }

    public function test_guest_cannot_access_ordens(): void
    {
        $response = $this->get('/ordens_servicos');

        $response->assertRedirect(route('login'));
    }

    public function test_kanban_board_actually_renders_for_authorized_user(): void
    {
        // Regressão: a view usava @can('gerenciar-ordens_servicos'), um Gate que
        // não existe mais desde a migração pra Policies — a página respondia 200
        // mas mostrava só "Você não tem permissão", nunca o quadro de verdade.
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create();

        $response = $this->actingAs($user)->get('/ordens_servicos');

        $response->assertOk();
        $response->assertDontSee('Você não tem permissão');
        $response->assertSee($ordem->numero_os);
    }

    public function test_gerar_numero_os_does_not_collide_with_soft_deleted_ordem(): void
    {
        $ordem = new Ordem;
        $ordem->numero_os = $ordem->gerarNumeroOS();
        $ordem->client_id = Client::factory()->create()->id;
        $ordem->funcionario_id = $this->funcionario()->id;
        $ordem->data_abertura = now();
        $ordem->data_entrega_prevista = now()->addWeek();
        $ordem->status = 'aberta';
        $ordem->valor_total = 100;
        $ordem->valor_restante = 100;
        $ordem->save();

        $primeiroNumero = $ordem->numero_os;
        $ordem->delete();

        $segundoNumero = (new Ordem)->gerarNumeroOS();

        $this->assertNotEquals($primeiroNumero, $segundoNumero);
    }

    public function test_gerar_numero_os_ignores_numero_os_fora_do_padrao(): void
    {
        // Simula dados de fábrica com um numero_os fora do formato OS{ano}{mes}{seq}.
        Ordem::factory()->create(['numero_os' => 'OS9999999999']);

        $numero = (new Ordem)->gerarNumeroOS();

        $this->assertMatchesRegularExpression('/^OS\d{4}\d{2}001$/', $numero);
    }
}
