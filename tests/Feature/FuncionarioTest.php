<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FuncionarioTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    public function test_authorized_user_can_create_a_funcionario(): void
    {
        $response = $this->actingAs($this->admin())->post('/funcionarios', [
            'name' => 'Funcionario Teste',
            'usuario' => 'func.teste',
            'email' => 'func@teste.com',
            'password' => 'senha123',
            'cpf' => '999.888.777-66',
            'nivel_acesso' => 'funcionario',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertDatabaseHas('users', ['usuario' => 'func.teste']);
    }

    public function test_unauthorized_user_cannot_access_funcionarios(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->get('/funcionarios');

        $response->assertForbidden();
    }

    public function test_authorized_user_can_update_a_funcionario(): void
    {
        $funcionario = User::factory()->create(['name' => 'Nome Antigo', 'nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($this->admin())->put("/funcionarios/{$funcionario->id}", [
            'name' => 'Nome Novo',
            'usuario' => $funcionario->usuario,
            'email' => $funcionario->email,
            'cpf' => $funcionario->cpf,
            'nivel_acesso' => 'funcionario',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertDatabaseHas('users', ['id' => $funcionario->id, 'name' => 'Nome Novo']);
    }

    public function test_deleting_a_funcionario_soft_deletes_it(): void
    {
        $funcionario = User::factory()->create();

        $response = $this->actingAs($this->admin())->delete("/funcionarios/excluir_funcionario/{$funcionario->id}");

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertSoftDeleted('users', ['id' => $funcionario->id]);
    }

    public function test_authorized_user_sees_novo_funcionario_button(): void
    {
        // Regressão: a view usava @can('gerenciar-funcionarios'), um Gate que não
        // existe mais desde a migração pra Policies — o botão nunca aparecia,
        // nem pra administrador.
        $response = $this->actingAs($this->admin())->get('/funcionarios');

        $response->assertOk();
        $response->assertSee('Novo Funcionário');
    }
}
