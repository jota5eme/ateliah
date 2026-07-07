<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Ordem;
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

        $response = $this->actingAs($user)->post('/ordens_servicos', [
            'client_id' => $client->id,
            'data_abertura' => now()->format('Y-m-d'),
            'data_entrega_prevista' => now()->addWeek()->format('Y-m-d'),
            'valor_total' => 150.00,
            'sinal_adiantamento' => 50.00,
            'forma_pagamento' => 'pix',
            'itens' => [
                ['descricao' => 'Ajuste de calça', 'tipo_servico' => 'ajuste', 'quantidade' => 1, 'valor_unitario' => 150.00],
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

    public function test_authorized_user_can_update_ordem_status(): void
    {
        $user = $this->funcionario();
        $ordem = Ordem::factory()->create(['status' => 'pronta_retirada']);

        $response = $this->actingAs($user)->patch("/ordens_servicos/{$ordem->id}", [
            'status' => 'finalizada',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('ordens', ['id' => $ordem->id, 'status' => 'finalizada']);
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
}
