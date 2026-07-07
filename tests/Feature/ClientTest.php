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

    public function test_deleting_a_client_soft_deletes_it_and_preserves_linked_ordem(): void
    {
        $client = Client::factory()->create();
        $funcionario = User::factory()->create();
        $ordem = \App\Models\Ordem::factory()->create([
            'client_id' => $client->id,
            'funcionario_id' => $funcionario->id,
        ]);

        $response = $this->actingAs($this->admin())->delete("/clientes/{$client->id}");

        $response->assertRedirect(route('dashboard.clientes'));
        $this->assertSoftDeleted('clients', ['id' => $client->id]);
        $this->assertDatabaseHas('ordens', ['id' => $ordem->id]);
    }

    public function test_client_details_page_shows_ordem_history(): void
    {
        $client = Client::factory()->create();
        $funcionario = User::factory()->create();
        $ordem = \App\Models\Ordem::factory()->create([
            'client_id' => $client->id,
            'funcionario_id' => $funcionario->id,
        ]);

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $client->id));

        $response->assertOk();
        $response->assertSee($ordem->numero_os);
    }

    public function test_client_details_page_shows_empty_state_without_ordens(): void
    {
        $client = Client::factory()->create();

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $client->id));

        $response->assertOk();
        $response->assertSee('Nenhuma Ordem de Serviço registrada');
    }
}
