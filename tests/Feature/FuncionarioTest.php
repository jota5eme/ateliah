<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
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
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertDatabaseHas('users', ['usuario' => 'func.teste']);
    }

    public function test_creating_a_funcionario_persists_endereco(): void
    {
        // Regressão: o formulário de cadastro tinha campos separados de
        // numero/complemento/bairro que a StoreFuncionarioRequest nunca validava
        // nem o controller lia — eram descartados silenciosamente. O formulário
        // foi simplificado pra um único campo "endereco", que precisa persistir.
        $response = $this->actingAs($this->admin())->post('/funcionarios', [
            'name' => 'Funcionario Endereco',
            'usuario' => 'func.endereco',
            'email' => 'func.endereco@teste.com',
            'password' => 'senha123',
            'cpf' => '111.222.333-44',
            'nivel_acesso' => 'funcionario',
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
            'endereco' => 'Rua das Palmeiras, 123, Centro',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertDatabaseHas('users', [
            'usuario' => 'func.endereco',
            'endereco' => 'Rua das Palmeiras, 123, Centro',
        ]);
    }

    public function test_gerente_cannot_access_funcionarios(): void
    {
        // Gestão de funcionários é restrita a administrador — gerente não gerencia
        // outros funcionários (nem a si mesmo), só administrador.
        $gerente = User::factory()->create(['nivel_acesso' => 'gerente']);

        $response = $this->actingAs($gerente)->get('/funcionarios');

        $response->assertForbidden();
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
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertDatabaseHas('users', ['id' => $funcionario->id, 'name' => 'Nome Novo']);
    }

    public function test_updating_a_funcionario_without_password_keeps_old_password(): void
    {
        // Regressão crítica: update() usava fill($request->all()), e o campo de
        // senha vazio no formulário virava string vazia, que o cast 'hashed' do
        // model transformava num hash válido — apagando a senha do funcionário
        // toda vez que ele era editado sem trocar a senha.
        $funcionario = User::factory()->create([
            'usuario' => 'func.senha',
            'password' => 'senha-original',
            'nivel_acesso' => 'funcionario',
        ]);

        $response = $this->actingAs($this->admin())->put("/funcionarios/{$funcionario->id}", [
            'name' => $funcionario->name,
            'usuario' => $funcionario->usuario,
            'email' => $funcionario->email,
            'cpf' => $funcionario->cpf,
            'nivel_acesso' => 'funcionario',
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
            'password' => '',
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $this->assertTrue(Hash::check('senha-original', $funcionario->fresh()->password));
    }

    public function test_updating_a_funcionario_with_new_password_hashes_it(): void
    {
        $funcionario = User::factory()->create(['password' => 'senha-antiga', 'nivel_acesso' => 'funcionario']);

        $this->actingAs($this->admin())->put("/funcionarios/{$funcionario->id}", [
            'name' => $funcionario->name,
            'usuario' => $funcionario->usuario,
            'email' => $funcionario->email,
            'cpf' => $funcionario->cpf,
            'nivel_acesso' => 'funcionario',
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
            'password' => 'senha-nova-123',
        ]);

        $funcionario->refresh();
        $this->assertTrue(Hash::check('senha-nova-123', $funcionario->password));
        $this->assertFalse(Hash::check('senha-antiga', $funcionario->password));
    }

    public function test_updating_a_funcionario_that_already_has_a_photo_does_not_crash(): void
    {
        // Regressão: update() fazia fill($request->except('password')) ANTES de
        // ler a foto antiga — como 'photo' é fillable e o arquivo enviado entra
        // no fill(), a leitura pegava o UploadedFile em vez do path salvo, e
        // Storage::delete() quebrava tentando converter o objeto pra string.
        Storage::fake('public');
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario', 'photo' => 'photos/antiga.jpg']);
        Storage::disk('public')->put('photos/antiga.jpg', 'conteudo-fake');

        $response = $this->actingAs($this->admin())->put("/funcionarios/{$funcionario->id}", [
            'name' => $funcionario->name,
            'usuario' => $funcionario->usuario,
            'email' => $funcionario->email,
            'cpf' => $funcionario->cpf,
            'nivel_acesso' => 'funcionario',
            'cargo' => 'atendente',
            'departamento' => 'atendimento',
            'photo' => UploadedFile::fake()->image('nova.jpg'),
        ]);

        $response->assertRedirect(route('funcionarios.index'));
        $response->assertSessionDoesntHaveErrors();
        $funcionario->refresh();
        $this->assertNotEquals('photos/antiga.jpg', $funcionario->photo);
        Storage::disk('public')->assertMissing('photos/antiga.jpg');
        Storage::disk('public')->assertExists($funcionario->photo);
    }

    public function test_deleting_a_funcionario_soft_deletes_it(): void
    {
        $funcionario = User::factory()->create();

        $response = $this->actingAs($this->admin())->delete("/funcionarios/{$funcionario->id}");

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
