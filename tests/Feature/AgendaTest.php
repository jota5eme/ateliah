<?php

namespace Tests\Feature;

use App\Models\Trabalho;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    private function funcionario(): User
    {
        return User::factory()->create(['nivel_acesso' => 'funcionario']);
    }

    public function test_agenda_loads_for_authorized_user(): void
    {
        $user = $this->funcionario();

        $response = $this->actingAs($user)->get(route('agenda.index'));

        $response->assertOk();
    }

    public function test_agenda_shows_trabalho_on_its_entrega_day(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create([
            'status' => 'em_producao',
            'data_entrega_prevista' => now()->startOfWeek()->addDays(2),
        ]);

        $response = $this->actingAs($user)->get(route('agenda.index'));

        $response->assertOk();
        $response->assertSee($trabalho->client->name);
        $response->assertSee('Entregar');
    }

    public function test_agenda_shows_trabalho_on_its_prova_day(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create([
            'status' => 'em_producao',
            'data_entrega_prevista' => now()->addMonth(),
            'data_prova' => now()->startOfWeek()->addDays(1),
        ]);

        $response = $this->actingAs($user)->get(route('agenda.index'));

        $response->assertOk();
        $response->assertSee($trabalho->client->name);
        $response->assertSee('Prova');
    }

    public function test_agenda_does_not_show_cancelada_trabalhos(): void
    {
        $user = $this->funcionario();
        $trabalho = Trabalho::factory()->create([
            'status' => 'cancelada',
            'data_entrega_prevista' => now()->startOfWeek()->addDays(2),
        ]);

        $response = $this->actingAs($user)->get(route('agenda.index'));

        $response->assertOk();
        $response->assertDontSee($trabalho->client->name);
    }

    public function test_guest_cannot_access_agenda(): void
    {
        $response = $this->get(route('agenda.index'));

        $response->assertRedirect(route('login'));
    }
}
