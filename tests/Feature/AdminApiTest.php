<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AdminApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_creates_technician_account_and_role_is_forced(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/admin/technicians', [
            'name' => 'Teknisi Baru',
            'email' => 'teknisi.baru@example.com',
            'password' => 'password123',
            'role' => UserRole::Pelapor->value,
        ])->assertCreated()->assertJsonPath('data.role', UserRole::Teknisi->value);

        $this->assertDatabaseHas('users', [
            'email' => 'teknisi.baru@example.com',
            'role' => UserRole::Teknisi->value,
        ]);
    }

    public function test_reporter_cannot_create_technician_account(): void
    {
        Sanctum::actingAs(User::factory()->reporter()->create());

        $this->postJson('/api/admin/technicians', [
            'name' => 'Nakal',
            'email' => 'nakal@example.com',
            'password' => 'password123',
        ])->assertStatus(403)->assertJsonPath('success', false);
    }

    public function test_technician_performance_summary_counts_resolved_tickets(): void
    {
        $admin = User::factory()->admin()->create();
        $technician = User::factory()->technician()->create(['name' => 'Teknisi Satu']);
        $reporter = User::factory()->reporter()->create();

        Ticket::factory()->resolved($technician)->create(['reporter_id' => $reporter->id]);
        Ticket::factory()->inProgress($technician)->create(['reporter_id' => $reporter->id]);

        Sanctum::actingAs($admin);

        $this->getJson('/api/admin/technicians/performance')
            ->assertOk()
            ->assertJsonPath('data.0.technician.id', $technician->id)
            ->assertJsonPath('data.0.resolved', 1)
            ->assertJsonPath('data.0.in_progress', 1)
            ->assertJsonPath('data.0.total_handled', 2);
    }

    public function test_admin_assign_requires_technician_id(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        Sanctum::actingAs($admin);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
        ])->assertStatus(422)->assertJsonValidationErrors('technician_id');

        $this->assertDatabaseCount('ticket_logs', 0);
        $this->assertSame(TicketStatus::Open, $ticket->fresh()->status);
    }

    public function test_admin_assigns_open_ticket_to_a_technician(): void
    {
        $admin = User::factory()->admin()->create();
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        Sanctum::actingAs($admin);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
            'technician_id' => $technician->id,
            'note' => 'Ditugaskan ke teknisi.',
        ])->assertOk()
            ->assertJsonPath('data.status', TicketStatus::InProgress->value)
            ->assertJsonPath('data.technician.id', $technician->id)
            ->assertJsonPath('data.version', 2);

        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'old_status' => TicketStatus::Open->value,
            'new_status' => TicketStatus::InProgress->value,
        ]);
    }
}
