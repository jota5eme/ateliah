<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Password;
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

    public function test_forgot_password_form_loads(): void
    {
        $response = $this->get(route('password.request'));

        $response->assertOk();
    }

    public function test_requesting_reset_link_creates_token(): void
    {
        $user = User::factory()->create(['email' => 'reset@teste.com']);

        $response = $this->post(route('password.email'), ['email' => 'reset@teste.com']);

        $response->assertRedirect();
        $this->assertDatabaseHas('password_reset_tokens', ['email' => 'reset@teste.com']);
    }

    public function test_resetting_password_with_valid_token_changes_password(): void
    {
        $user = User::factory()->create([
            'usuario' => 'resetuser',
            'password' => bcrypt('senha-antiga'),
        ]);
        $token = Password::createToken($user);

        $response = $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'senha-nova-123',
            'password_confirmation' => 'senha-nova-123',
        ]);

        $response->assertRedirect(route('login'));

        $this->post('/logout');
        $this->post('/login', ['usuario' => 'resetuser', 'password' => 'senha-antiga']);
        $this->assertGuest();

        $this->post('/login', ['usuario' => 'resetuser', 'password' => 'senha-nova-123']);
        $this->assertAuthenticatedAs($user->fresh());
    }

    public function test_resetting_password_with_invalid_token_fails(): void
    {
        $user = User::factory()->create();

        $response = $this->post(route('password.update'), [
            'token' => 'token-invalido',
            'email' => $user->email,
            'password' => 'senha-nova-123',
            'password_confirmation' => 'senha-nova-123',
        ]);

        $response->assertSessionHasErrors('email');
    }
}
