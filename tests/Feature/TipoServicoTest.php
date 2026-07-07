<?php

namespace Tests\Feature;

use App\Models\TipoServico;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipoServicoTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    public function test_authorized_user_can_create_a_tipo_servico(): void
    {
        $response = $this->actingAs($this->admin())->post(route('dashboard.configuracoes.tipos_servico.store'), [
            'nome' => 'Bordado',
        ]);

        $response->assertRedirect(route('dashboard.configuracoes'));
        $this->assertDatabaseHas('tipos_servico', ['nome' => 'Bordado', 'slug' => 'bordado']);
    }

    public function test_unauthorized_user_cannot_create_a_tipo_servico(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->post(route('dashboard.configuracoes.tipos_servico.store'), [
            'nome' => 'Bordado',
        ]);

        $response->assertForbidden();
    }

    public function test_authorized_user_can_rename_a_tipo_servico(): void
    {
        $tipo = TipoServico::factory()->create(['nome' => 'Nome Antigo']);

        $response = $this->actingAs($this->admin())
            ->put(route('dashboard.configuracoes.tipos_servico.update', $tipo->id), ['nome' => 'Nome Novo']);

        $response->assertRedirect(route('dashboard.configuracoes'));
        $this->assertDatabaseHas('tipos_servico', ['id' => $tipo->id, 'nome' => 'Nome Novo']);
    }

    public function test_authorized_user_can_ativar_and_inativar_a_tipo_servico(): void
    {
        $tipo = TipoServico::factory()->create(['ativo' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('dashboard.configuracoes.tipos_servico.inativar', $tipo->id));
        $this->assertDatabaseHas('tipos_servico', ['id' => $tipo->id, 'ativo' => false]);

        $this->actingAs($admin)->put(route('dashboard.configuracoes.tipos_servico.ativar', $tipo->id));
        $this->assertDatabaseHas('tipos_servico', ['id' => $tipo->id, 'ativo' => true]);
    }

    public function test_inactive_tipo_servico_does_not_appear_in_nova_ordem_form(): void
    {
        $ativo = TipoServico::factory()->create(['nome' => 'Tipo Ativo', 'ativo' => true]);
        $inativo = TipoServico::factory()->create(['nome' => 'Tipo Inativo', 'ativo' => false]);

        $response = $this->actingAs(User::factory()->create(['nivel_acesso' => 'funcionario']))
            ->get(route('ordens_servicos.cadastrar_ordem'));

        $response->assertSee('Tipo Ativo');
        $response->assertDontSee('Tipo Inativo');
    }
}
