<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TicketStatusApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_illegal_transition_returns_422_without_audit_log(): void
    {
        $ticket = Ticket::factory()->open()->create(['version' => 1]);
        $technician = User::factory()->technician()->create();

        Sanctum::actingAs($technician);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::Resolved->value,
            'version' => 1,
        ])->assertStatus(422)->assertJsonPath('success', false);

        $this->assertDatabaseCount('ticket_logs', 0);

        $fresh = $ticket->fresh();
        $this->assertSame(1, $fresh->version);
        $this->assertSame(TicketStatus::Open, $fresh->status);
    }

    public function test_technician_claims_then_resolves_ticket(): void
    {
        $ticket = Ticket::factory()->open()->create(['version' => 1]);
        $technician = User::factory()->technician()->create();

        Sanctum::actingAs($technician);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
            'note' => 'Saya ambil tiket ini.',
        ])->assertOk()
            ->assertJsonPath('data.status', TicketStatus::InProgress->value)
            ->assertJsonPath('data.version', 2)
            ->assertJsonPath('data.technician.id', $technician->id);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::Resolved->value,
            'version' => 2,
            'note' => 'Perbaikan selesai.',
        ])->assertOk()
            ->assertJsonPath('data.status', TicketStatus::Resolved->value)
            ->assertJsonPath('data.version', 3);

        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'old_status' => TicketStatus::Open->value,
            'new_status' => TicketStatus::InProgress->value,
        ]);
        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'old_status' => TicketStatus::InProgress->value,
            'new_status' => TicketStatus::Resolved->value,
        ]);
    }

    public function test_stale_version_returns_409_and_writes_no_log(): void
    {
        $ticket = Ticket::factory()->open()->create(['version' => 2]);
        $technician = User::factory()->technician()->create();

        Sanctum::actingAs($technician);

        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
        ])->assertStatus(409)->assertJsonPath('success', false);

        $this->assertDatabaseCount('ticket_logs', 0);

        $fresh = $ticket->fresh();
        $this->assertSame(2, $fresh->version);
        $this->assertSame(TicketStatus::Open, $fresh->status);
    }

    public function test_second_technician_claiming_the_same_ticket_gets_409(): void
    {
        $ticket = Ticket::factory()->open()->create(['version' => 1]);
        $technicianA = User::factory()->technician()->create();
        $technicianB = User::factory()->technician()->create();

        Sanctum::actingAs($technicianA);
        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
        ])->assertOk();

        Sanctum::actingAs($technicianB);
        $this->patchJson("/api/tickets/{$ticket->id}/status", [
            'new_status' => TicketStatus::InProgress->value,
            'version' => 1,
        ])->assertStatus(409);

        $this->assertDatabaseCount('ticket_logs', 1);

        $fresh = $ticket->fresh();
        $this->assertSame($technicianA->id, $fresh->technician_id);
        $this->assertSame(2, $fresh->version);
    }
}
