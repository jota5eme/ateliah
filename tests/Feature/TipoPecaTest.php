<?php

namespace Tests\Feature;

use App\Models\TipoPeca;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TipoPecaTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    public function test_authorized_user_can_create_a_tipo_peca(): void
    {
        $response = $this->actingAs($this->admin())->post(route('dashboard.configuracoes.tipos_peca.store'), [
            'nome' => 'Colete',
        ]);

        $response->assertRedirect(route('dashboard.configuracoes'));
        $this->assertDatabaseHas('tipos_peca', ['nome' => 'Colete', 'slug' => 'colete']);
    }

    public function test_unauthorized_user_cannot_create_a_tipo_peca(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->post(route('dashboard.configuracoes.tipos_peca.store'), [
            'nome' => 'Colete',
        ]);

        $response->assertForbidden();
    }

    public function test_authorized_user_can_rename_a_tipo_peca(): void
    {
        $tipo = TipoPeca::factory()->create(['nome' => 'Nome Antigo']);

        $response = $this->actingAs($this->admin())
            ->put(route('dashboard.configuracoes.tipos_peca.update', $tipo->id), ['nome' => 'Nome Novo']);

        $response->assertRedirect(route('dashboard.configuracoes'));
        $this->assertDatabaseHas('tipos_peca', ['id' => $tipo->id, 'nome' => 'Nome Novo']);
    }

    public function test_renaming_a_tipo_peca_does_not_change_its_slug(): void
    {
        // O slug fica gravado em pecas.tipo_peca (string) e no caminho da
        // ilustração — diferente de tipos_servico, mudar o slug aqui
        // deixaria peças já cadastradas órfãs de nome/ilustração.
        $tipo = TipoPeca::factory()->create(['nome' => 'Capa', 'slug' => 'capa']);

        $this->actingAs($this->admin())
            ->put(route('dashboard.configuracoes.tipos_peca.update', $tipo->id), ['nome' => 'Capa Longa']);

        $this->assertDatabaseHas('tipos_peca', ['id' => $tipo->id, 'nome' => 'Capa Longa', 'slug' => 'capa']);
    }

    public function test_authorized_user_can_ativar_and_inativar_a_tipo_peca(): void
    {
        $tipo = TipoPeca::factory()->create(['ativo' => true]);
        $admin = $this->admin();

        $this->actingAs($admin)->put(route('dashboard.configuracoes.tipos_peca.inativar', $tipo->id));
        $this->assertDatabaseHas('tipos_peca', ['id' => $tipo->id, 'ativo' => false]);

        $this->actingAs($admin)->put(route('dashboard.configuracoes.tipos_peca.ativar', $tipo->id));
        $this->assertDatabaseHas('tipos_peca', ['id' => $tipo->id, 'ativo' => true]);
    }

    public function test_inactive_tipo_peca_does_not_appear_in_novo_trabalho_form(): void
    {
        TipoPeca::factory()->create(['nome' => 'Tipo Ativo', 'ativo' => true]);
        TipoPeca::factory()->create(['nome' => 'Tipo Inativo', 'ativo' => false]);

        $response = $this->actingAs(User::factory()->create(['nivel_acesso' => 'funcionario']))
            ->get(route('trabalhos.cadastrar_trabalho'));

        $response->assertSee('Tipo Ativo');
        $response->assertDontSee('Tipo Inativo');
    }
}
