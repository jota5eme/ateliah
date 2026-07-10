<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ClientTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    public function test_authorized_user_can_create_a_client(): void
    {
        $response = $this->actingAs($this->admin())->post('/clientes', [
            'name' => 'Cliente Teste',
            'cpf' => '111.222.333-44',
            'email' => 'cliente@teste.com',
            'telefone' => '(11) 90000-0000',
            'endereco' => 'Rua Teste',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01000-000',
        ]);

        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertDatabaseHas('clients', ['cpf' => '111.222.333-44']);
    }

    public function test_creating_a_client_persists_numero_complemento_bairro(): void
    {
        // Regressão: os campos eram capturados pelo formulário e existem na
        // tabela, mas o controller nunca os atribuía ao model — descartados
        // silenciosamente.
        $response = $this->actingAs($this->admin())->post('/clientes', [
            'name' => 'Cliente Endereco',
            'cpf' => '222.333.444-55',
            'email' => 'endereco@teste.com',
            'telefone' => '(11) 90000-0000',
            'endereco' => 'Rua Teste',
            'numero' => '123',
            'complemento' => 'Apto 45',
            'bairro' => 'Centro',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01000-000',
        ]);

        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertDatabaseHas('clients', [
            'cpf' => '222.333.444-55',
            'numero' => '123',
            'complemento' => 'Apto 45',
            'bairro' => 'Centro',
        ]);
    }

    public function test_ativar_and_inativar_cliente_redirect_successfully(): void
    {
        // Regressão: os dois redirecionavam pra 'clientes.index', rota que
        // não existe — quebrava com RouteNotFoundException.
        $client = Client::factory()->create(['ativo' => false]);

        $response = $this->actingAs($this->admin())->put(route('clientes.ativar', $client->id));
        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'ativo' => true]);

        $response = $this->actingAs($this->admin())->put(route('clientes.inativar', $client->id));
        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'ativo' => false]);
    }

    public function test_creating_a_client_requires_a_unique_cpf(): void
    {
        Client::factory()->create(['cpf' => '111.222.333-44']);

        $response = $this->actingAs($this->admin())->post('/clientes', [
            'name' => 'Outro Cliente',
            'cpf' => '111.222.333-44',
            'email' => 'outro@teste.com',
            'telefone' => '(11) 90000-0000',
            'endereco' => 'Rua Teste',
            'cidade' => 'São Paulo',
            'estado' => 'SP',
            'cep' => '01000-000',
        ]);

        $response->assertSessionHasErrors('cpf');
    }

    public function test_validation_errors_are_rendered_on_cadastrar_clientes_form(): void
    {
        // Regressão: o formulário de cadastro não tinha nenhum @error — o
        // usuário era redirecionado de volta sem nenhuma explicação de por
        // que o cadastro falhou. followingRedirects() reproduz o fluxo real
        // do navegador: segue o redirect e renderiza a tela com os erros
        // já compartilhados na sessão.
        $response = $this->actingAs($this->admin())
            ->from(route('clientes.cadastrar_clientes'))
            ->followingRedirects()
            ->post('/clientes', ['name' => 'Cliente Sem Nada']);

        $response->assertOk();
        $response->assertSee('O campo telefone é obrigatório.');
        $response->assertSee('O campo endereço é obrigatório.');
    }

    public function test_authorized_user_can_update_a_client(): void
    {
        $client = Client::factory()->create(['name' => 'Nome Antigo']);

        $response = $this->actingAs($this->admin())->put("/clientes/{$client->id}", [
            'name' => 'Nome Novo',
            'cpf' => $client->cpf,
            'email' => $client->email,
            'telefone' => $client->telefone,
            'endereco' => $client->endereco,
            'cidade' => $client->cidade,
            'estado' => $client->estado,
            'cep' => $client->cep,
        ]);

        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertDatabaseHas('clients', ['id' => $client->id, 'name' => 'Nome Novo']);
    }

    public function test_deleting_a_client_soft_deletes_it_and_preserves_linked_trabalho(): void
    {
        $client = Client::factory()->create();
        $funcionario = User::factory()->create();
        $trabalho = \App\Models\Trabalho::factory()->create([
            'client_id' => $client->id,
            'funcionario_id' => $funcionario->id,
        ]);

        $response = $this->actingAs($this->admin())->delete("/clientes/{$client->id}");

        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertSoftDeleted('clients', ['id' => $client->id]);
        $this->assertDatabaseHas('trabalhos', ['id' => $trabalho->id]);
    }

    public function test_client_details_page_shows_trabalho_history(): void
    {
        $client = Client::factory()->create();
        $funcionario = User::factory()->create();
        $trabalho = \App\Models\Trabalho::factory()->create([
            'client_id' => $client->id,
            'funcionario_id' => $funcionario->id,
        ]);

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $client->id));

        $response->assertOk();
        $response->assertSee($trabalho->numero_trabalho);
    }

    public function test_client_details_tabs_have_proper_aria_attributes(): void
    {
        // Regressão: o container tinha role="tablist", mas os botões e
        // painéis não tinham role="tab"/aria-selected/role="tabpanel" —
        // leitor de tela não anunciava qual aba estava selecionada.
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $client->id));

        $response->assertOk();
        $response->assertSee('role="tab"', false);
        $response->assertSee('aria-selected="true"', false);
        $response->assertSee('role="tabpanel"', false);
    }

    public function test_client_details_page_shows_empty_state_without_trabalhos(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $client->id));

        $response->assertOk();
        $response->assertSee('Nenhum Trabalho registrado');
    }
}
