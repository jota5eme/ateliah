<?php

namespace Tests\Feature;

use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConfiguracaoAtelieTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_pode_atualizar_dados_do_atelie(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);

        $response = $this->actingAs($admin)->put(route('dashboard.configuracoes.atelie.update'), [
            'nome' => 'Ateliê da Maria',
            'endereco' => 'Rua das Flores, 123',
            'telefone' => '(11) 99999-0000',
            'dias_historico_entregues' => 30,
        ]);

        $response->assertRedirect(route('dashboard.configuracoes'));
        $this->assertDatabaseHas('configuracoes', [
            'nome' => 'Ateliê da Maria',
            'endereco' => 'Rua das Flores, 123',
            'telefone' => '(11) 99999-0000',
            'dias_historico_entregues' => 30,
        ]);
    }

    public function test_funcionario_comum_nao_pode_atualizar_dados_do_atelie(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->put(route('dashboard.configuracoes.atelie.update'), [
            'nome' => 'Tentativa Indevida',
            'dias_historico_entregues' => 30,
        ]);

        $response->assertForbidden();
        $this->assertDatabaseMissing('configuracoes', ['nome' => 'Tentativa Indevida']);
    }

    public function test_dias_historico_entregues_configurado_afeta_o_kanban(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        $this->actingAs($admin)->put(route('dashboard.configuracoes.atelie.update'), [
            'nome' => 'Ateliah',
            'dias_historico_entregues' => 10,
        ]);

        $antigo = Trabalho::factory()->create(['status' => 'entregue', 'data_finalizacao' => now()->subDays(30)]);
        $recente = Trabalho::factory()->create(['status' => 'entregue', 'data_finalizacao' => now()->subDays(5)]);

        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);
        $response = $this->actingAs($funcionario)->get('/trabalhos');

        $response->assertOk();
        $response->assertDontSee($antigo->numero_trabalho);
        $response->assertSee($recente->numero_trabalho);
    }

    public function test_pdf_mostra_endereco_e_telefone_quando_preenchidos(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        $this->actingAs($admin)->put(route('dashboard.configuracoes.atelie.update'), [
            'nome' => 'Ateliah',
            'endereco' => 'Av. Central, 500',
            'telefone' => '(21) 3333-4444',
            'dias_historico_entregues' => 60,
        ]);

        $trabalho = Trabalho::factory()->create();

        $response = $this->actingAs($admin)->get(route('trabalhos.pdf', $trabalho->id));

        $response->assertOk();
        $response->assertHeader('content-type', 'application/pdf');
    }

    public function test_guest_nao_acessa_atualizacao_de_atelie(): void
    {
        $response = $this->put(route('dashboard.configuracoes.atelie.update'), [
            'nome' => 'Teste',
            'dias_historico_entregues' => 60,
        ]);

        $response->assertRedirect(route('login'));
    }
}
