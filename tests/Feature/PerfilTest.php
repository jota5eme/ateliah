<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PerfilTest extends TestCase
{
    use RefreshDatabase;

    public function test_funcionario_comum_consegue_abrir_configuracoes(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->get(route('dashboard.configuracoes'));

        $response->assertOk();
        $response->assertSee('Meu perfil');
    }

    public function test_funcionario_comum_nao_ve_secao_de_tipos_de_servico(): void
    {
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($funcionario)->get(route('dashboard.configuracoes'));

        $response->assertDontSee('Tipos de Serviço');
        $response->assertDontSee('Tipos de Peça');
    }

    public function test_admin_ve_todas_as_secoes(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);

        $response = $this->actingAs($admin)->get(route('dashboard.configuracoes'));

        $response->assertSee('Meu perfil');
        $response->assertSee('Tipos de Serviço');
        $response->assertSee('Tipos de Peça');
    }

    public function test_usuario_pode_atualizar_nome_e_email(): void
    {
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'name' => 'Nome Antigo']);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => 'Nome Novo',
            'email' => 'novo@exemplo.com',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('users', ['id' => $usuario->id, 'name' => 'Nome Novo', 'email' => 'novo@exemplo.com']);
    }

    public function test_trocar_senha_com_senha_atual_errada_e_rejeitado(): void
    {
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'password' => Hash::make('senha-antiga')]);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => $usuario->name,
            'email' => $usuario->email,
            'senha_atual' => 'senha-errada',
            'password' => 'senha-nova-123',
            'password_confirmation' => 'senha-nova-123',
        ]);

        $response->assertSessionHasErrors('senha_atual');
        $this->assertTrue(Hash::check('senha-antiga', $usuario->fresh()->password));
    }

    public function test_trocar_senha_com_senha_atual_correta_funciona(): void
    {
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'password' => Hash::make('senha-antiga')]);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => $usuario->name,
            'email' => $usuario->email,
            'senha_atual' => 'senha-antiga',
            'password' => 'senha-nova-123',
            'password_confirmation' => 'senha-nova-123',
        ]);

        $response->assertSessionDoesntHaveErrors();
        $this->assertTrue(Hash::check('senha-nova-123', $usuario->fresh()->password));
    }

    public function test_deixar_campos_de_senha_em_branco_mantem_a_senha_atual(): void
    {
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'password' => Hash::make('senha-atual')]);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => $usuario->name,
            'email' => $usuario->email,
        ]);

        $response->assertSessionDoesntHaveErrors();
        $this->assertTrue(Hash::check('senha-atual', $usuario->fresh()->password));
    }

    public function test_atualizar_nome_com_campo_senha_atual_vazio_no_form_nao_falha(): void
    {
        // Regressão: o form real sempre manda "senha_atual" (mesmo vazio, se o
        // usuário não digitou nada), diferente do teste acima que nem inclui o
        // campo. Isso não pode disparar a validação current_password.
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'password' => Hash::make('senha-atual')]);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => 'Nome Atualizado',
            'email' => $usuario->email,
            'senha_atual' => '',
            'password' => '',
            'password_confirmation' => '',
        ]);

        $response->assertSessionDoesntHaveErrors();
        $this->assertDatabaseHas('users', ['id' => $usuario->id, 'name' => 'Nome Atualizado']);
        $this->assertTrue(Hash::check('senha-atual', $usuario->fresh()->password));
    }

    public function test_usuario_pode_atualizar_a_propria_foto(): void
    {
        Storage::fake('public');
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $response = $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => $usuario->name,
            'email' => $usuario->email,
            'photo' => UploadedFile::fake()->image('foto.jpg'),
        ]);

        $response->assertSessionDoesntHaveErrors();
        $usuario->refresh();
        $this->assertNotNull($usuario->photo);
        Storage::disk('public')->assertExists($usuario->photo);
    }

    public function test_trocar_a_foto_apaga_a_foto_antiga_do_storage(): void
    {
        Storage::fake('public');
        $usuario = User::factory()->create(['nivel_acesso' => 'funcionario', 'photo' => 'photos/antiga.jpg']);
        Storage::disk('public')->put('photos/antiga.jpg', 'conteudo-fake');

        $this->actingAs($usuario)->put(route('perfil.update'), [
            'name' => $usuario->name,
            'email' => $usuario->email,
            'photo' => UploadedFile::fake()->image('nova.jpg'),
        ]);

        Storage::disk('public')->assertMissing('photos/antiga.jpg');
    }

    public function test_atalho_de_funcionarios_so_aparece_pra_quem_gerencia(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        $funcionario = User::factory()->create(['nivel_acesso' => 'funcionario']);

        $this->actingAs($admin)->get(route('dashboard.configuracoes'))->assertSee('Funcionários');
        $this->actingAs($funcionario)->get(route('dashboard.configuracoes'))->assertDontSee('Funcionários');
    }

    public function test_guest_nao_acessa_configuracoes(): void
    {
        $response = $this->get(route('dashboard.configuracoes'));

        $response->assertRedirect(route('login'));
    }
}
