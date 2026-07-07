<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'usuario' => 'testuser',
            'password' => bcrypt('senha-correta'),
            'nivel_acesso' => 'administrador',
        ]);

        $response = $this->post('/login', [
            'usuario' => 'testuser',
            'password' => 'senha-correta',
        ]);

        $response->assertRedirect(route('dashboard.index'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_credentials(): void
    {
        User::factory()->create([
            'usuario' => 'testuser',
            'password' => bcrypt('senha-correta'),
        ]);

        $response = $this->post('/login', [
            'usuario' => 'testuser',
            'password' => 'senha-errada',
        ]);

        $response->assertSessionHasErrors('usuario');
        $this->assertGuest();
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }
}
