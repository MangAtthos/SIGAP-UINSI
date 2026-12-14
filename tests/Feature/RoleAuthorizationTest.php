<?php

namespace Tests\Feature;

use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_request_returns_401(): void
    {
        $this->getJson('/api/tickets')->assertStatus(401)->assertJsonPath('success', false);
    }

    public function test_reporter_cannot_change_ticket_status(): void
    {
        $reporter = User::factory()->reporter()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $reporter->id]);

        Sanctum::actingAs($reporter);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => 'IN_PROGRESS',
            'version' => 1,
        ])->assertStatus(403)->assertJsonPath('success', false);
    }

    public function test_reporter_cannot_access_admin_dashboard(): void
    {
        Sanctum::actingAs(User::factory()->reporter()->create());

        $this->getJson('/api/admin/dashboard')->assertStatus(403)->assertJsonPath('success', false);
    }

    public function test_technician_cannot_access_admin_routes(): void
    {
        Sanctum::actingAs(User::factory()->technician()->create());

        $this->getJson('/api/admin/technicians')->assertStatus(403)->assertJsonPath('success', false);
    }

    public function test_technician_cannot_create_ticket(): void
    {
        Sanctum::actingAs(User::factory()->technician()->create());

        $this->postJson('/api/tickets', [
            'title' => 'Tes',
            'description' => 'Tes',
            'location' => 'Gedung A',
            'category' => 'IT',
            'priority' => 'LOW',
        ])->assertStatus(403)->assertJsonPath('success', false);
    }

    public function test_reporter_cannot_view_or_comment_on_another_reporters_ticket(): void
    {
        $reporter = User::factory()->reporter()->create();
        $owner = User::factory()->reporter()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $owner->id]);

        Sanctum::actingAs($reporter);

        $this->getJson("/api/tickets/{$ticket->id}")->assertStatus(403);
        $this->postJson("/api/tickets/{$ticket->id}/comments", [
            'message' => 'Halo',
        ])->assertStatus(403);
    }
}
