<?php

namespace Tests\Feature;

use App\Models\Ordem;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_loads_when_some_status_has_no_ordens(): void
    {
        // Regressão: getStatusTotal() só retornava chaves pra status com pelo
        // menos 1 OS (groupBy). A view acessava $grupoStatus['aguardando_material']
        // direto, sem fallback, e quebrava com "Undefined array key" assim que
        // nenhuma OS estivesse nesse status específico.
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);
        Ordem::factory()->create(['status' => 'aberta']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
    }

    public function test_dashboard_loads_with_no_ordens_at_all(): void
    {
        $admin = User::factory()->create(['nivel_acesso' => 'administrador']);

        $response = $this->actingAs($admin)->get('/dashboard');

        $response->assertOk();
    }
}
