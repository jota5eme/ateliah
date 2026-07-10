<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BuscaTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_nao_acessa_a_busca(): void
    {
        $response = $this->get('/buscar?q=maria');

        $response->assertRedirect(route('login'));
    }

    public function test_termo_com_menos_de_2_caracteres_nao_busca_nada(): void
    {
        $usuario = User::factory()->create();
        Client::factory()->create(['name' => 'Maria Oliveira']);

        $response = $this->actingAs($usuario)->getJson('/buscar?q=m');

        $response->assertOk();
        $response->assertJson(['clientes' => [], 'trabalhos' => []]);
    }

    public function test_encontra_cliente_por_nome(): void
    {
        $usuario = User::factory()->create();
        $cliente = Client::factory()->create(['name' => 'Maria Oliveira']);
        Client::factory()->create(['name' => 'João Souza']);

        $response = $this->actingAs($usuario)->getJson('/buscar?q=maria');

        $response->assertOk();
        $response->assertJsonCount(1, 'clientes');
        $response->assertJsonFragment(['titulo' => 'Maria Oliveira']);
        $response->assertJsonMissing(['titulo' => 'João Souza']);
    }

    public function test_encontra_trabalho_por_numero(): void
    {
        $usuario = User::factory()->create();
        $trabalho = Trabalho::factory()->create(['numero_trabalho' => 'TR9999999999']);

        $response = $this->actingAs($usuario)->getJson('/buscar?q=9999999999');

        $response->assertOk();
        $response->assertJsonCount(1, 'trabalhos');
        $response->assertJsonFragment(['titulo' => '#TR9999999999']);
    }

    public function test_encontra_trabalho_pelo_nome_do_cliente(): void
    {
        $usuario = User::factory()->create();
        $cliente = Client::factory()->create(['name' => 'Fernanda Souza']);
        $trabalho = Trabalho::factory()->create(['client_id' => $cliente->id]);

        $response = $this->actingAs($usuario)->getJson('/buscar?q=Fernanda');

        $response->assertOk();
        $response->assertJsonCount(1, 'trabalhos');
        $response->assertJsonFragment(['subtitulo' => 'Fernanda Souza']);
    }

    public function test_resultado_traz_no_maximo_5_de_cada(): void
    {
        $usuario = User::factory()->create();
        Client::factory()->count(8)->create(['name' => 'Repetido Teste']);

        $response = $this->actingAs($usuario)->getJson('/buscar?q=Repetido');

        $response->assertOk();
        $response->assertJsonCount(5, 'clientes');
    }
}
