<?php

namespace Tests\Feature;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_register_forces_pelapor_role_and_returns_token(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Pelapor Baru',
            'email' => 'baru@example.com',
            'password' => 'password123',
            'role' => UserRole::Admin->value,
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.user.role', UserRole::Pelapor->value);

        $this->assertNotNull($response->json('data.token'));
        $this->assertDatabaseHas('users', [
            'email' => 'baru@example.com',
            'role' => UserRole::Pelapor->value,
        ]);
    }

    public function test_login_returns_token_and_role(): void
    {
        User::factory()->technician()->create(['email' => 'tech@example.com']);

        $response = $this->postJson('/api/login', [
            'email' => 'tech@example.com',
            'password' => 'password',
        ]);

        $response->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.role', UserRole::Teknisi->value);

        $this->assertNotEmpty($response->json('data.token'));
    }

    public function test_login_rejects_wrong_password_with_422(): void
    {
        User::factory()->create(['email' => 'user@example.com']);

        $this->postJson('/api/login', [
            'email' => 'user@example.com',
            'password' => 'wrong-password',
        ])->assertStatus(422)->assertJsonPath('success', false);
    }

    public function test_logout_revokes_current_token(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('auth_token')->plainTextToken;

        $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/logout')
            ->assertOk()
            ->assertJsonPath('success', true);

        $this->assertSame(0, $user->tokens()->count());
    }
}
