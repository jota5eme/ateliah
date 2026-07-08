<?php

namespace Tests\Feature;

use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads_with_no_trabalhos_at_all(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
    }

    public function test_dashboard_loads_with_trabalhos_in_varied_status(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        Trabalho::factory()->create(['status' => 'recebido']);
        Trabalho::factory()->create(['status' => 'entregue']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
    }

    public function test_clientes_dashboard_shows_real_trabalhos_count_per_client(): void
    {
        // Regressão: a listagem de clientes mostrava "7 serviços realizados"
        // fixo para todo mundo, nunca calculado de verdade por cliente.
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        $trabalho = Trabalho::factory()->create(['status' => 'em_producao']);
        Trabalho::factory()->create(['client_id' => $trabalho->client_id, 'status' => 'entregue']);

        $response = $this->actingAs($admin)->get('/dashboard/clientes');

        $response->assertOk();
        $response->assertSee('2 trabalho(s)');
        $response->assertSee('1 em produção');
    }

    public function test_dashboard_greets_the_logged_in_user_by_first_name(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador', 'name' => 'Ana Souza']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertSee('Olá, Ana!');
    }

    public function test_dashboard_shows_trabalho_com_entrega_hoje_em_precisa_de_atencao(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        $trabalho = Trabalho::factory()->create([
            'status' => 'recebido',
            'data_entrega_prevista' => now(),
        ]);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
        $response->assertViewHas('precisaAtencao', function ($precisaAtencao) use ($trabalho) {
            return $precisaAtencao->contains('id', $trabalho->id);
        });
    }
}
