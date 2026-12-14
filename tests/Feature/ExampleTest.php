<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_application_redirects_to_login(): void
    {
        $this->get('/')->assertRedirect('/login');
    }

    public function test_auth_pages_render(): void
    {
        $this->get('/login')->assertOk()->assertSee('Masuk ke Sistem');
        $this->get('/register')->assertOk()->assertSee('Daftar Sekarang');
    }

    public function test_dashboard_redirects_guests_to_login(): void
    {
        $this->get('/app')->assertRedirect('/login');
    }

    public function test_dashboard_redirects_authenticated_users_to_their_role_home(): void
    {
        $user = User::factory()->reporter()->create();

        $this->actingAs($user)
            ->get('/app')
            ->assertRedirect(route('pelapor.create'));
    }
}
