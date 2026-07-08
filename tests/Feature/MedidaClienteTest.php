<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\MedidaCliente;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MedidaClienteTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['nivel_acesso' => 'administrador']);
    }

    public function test_authorized_user_can_add_a_medida_to_a_client(): void
    {
        $cliente = Client::factory()->create();

        $response = $this->actingAs($this->admin())->post(route('clientes.medidas.store', $cliente->id), [
            'nome_medida' => 'Cintura',
            'valor' => '80cm',
        ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $this->assertDatabaseHas('medidas_cliente', ['client_id' => $cliente->id, 'nome_medida' => 'Cintura', 'valor' => '80cm']);
    }

    public function test_medida_appears_on_client_details_page(): void
    {
        $cliente = Client::factory()->create();
        MedidaCliente::factory()->create(['client_id' => $cliente->id, 'nome_medida' => 'Busto', 'valor' => '90cm']);

        $response = $this->actingAs($this->admin())->get(route('clientes.show', $cliente->id));

        $response->assertOk();
        $response->assertSee('Busto');
        $response->assertSee('90cm');
    }

    public function test_authorized_user_can_remove_a_medida(): void
    {
        $cliente = Client::factory()->create();
        $medida = MedidaCliente::factory()->create(['client_id' => $cliente->id]);

        $response = $this->actingAs($this->admin())->delete(route('clientes.medidas.destroy', [$cliente->id, $medida->id]));

        $response->assertRedirect();
        $this->assertDatabaseMissing('medidas_cliente', ['id' => $medida->id]);
    }

    public function test_cannot_delete_medida_belonging_to_another_client(): void
    {
        $cliente = Client::factory()->create();
        $outroCliente = Client::factory()->create();
        $medida = MedidaCliente::factory()->create(['client_id' => $outroCliente->id]);

        $response = $this->actingAs($this->admin())->delete(route('clientes.medidas.destroy', [$cliente->id, $medida->id]));

        $response->assertNotFound();
        $this->assertDatabaseHas('medidas_cliente', ['id' => $medida->id]);
    }
}
