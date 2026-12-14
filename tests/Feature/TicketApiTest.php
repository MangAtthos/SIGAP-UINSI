<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class TicketApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_reporter_creates_ticket_with_sla_and_initial_log(): void
    {
        $reporter = User::factory()->reporter()->create();
        Sanctum::actingAs($reporter);

        $response = $this->postJson('/api/tickets', [
            'title' => 'AC ruang kelas tidak dingin',
            'description' => 'AC hanya mengeluarkan angin.',
            'location' => 'Gedung B - Ruang B-203',
            'category' => 'GEDUNG',
            'priority' => 'URGENT',
        ]);

        $response->assertCreated()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', TicketStatus::Open->value)
            ->assertJsonPath('data.version', 1)
            ->assertJsonPath('data.priority', 'URGENT');

        $ticket = Ticket::query()->firstOrFail();

        $this->assertTrue(
            $ticket->sla_deadline->between(now()->addHours(4)->subMinute(), now()->addHours(4)->addMinute())
        );
        $this->assertDatabaseHas('ticket_logs', [
            'ticket_id' => $ticket->id,
            'actor_id' => $reporter->id,
            'old_status' => null,
            'new_status' => TicketStatus::Open->value,
        ]);
    }

    public function test_reporter_only_sees_their_own_tickets(): void
    {
        $reporter = User::factory()->reporter()->create();
        $other = User::factory()->reporter()->create();

        Ticket::factory()->create(['reporter_id' => $other->id]);
        $mine = Ticket::factory()->create(['reporter_id' => $reporter->id]);

        Sanctum::actingAs($reporter);

        $this->getJson('/api/tickets')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $mine->id);
    }

    public function test_ticket_detail_includes_version_logs_and_comments(): void
    {
        $reporter = User::factory()->reporter()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $reporter->id]);
        $ticket->logs()->create([
            'actor_id' => $reporter->id,
            'old_status' => null,
            'new_status' => TicketStatus::Open->value,
            'note' => 'Laporan dibuat.',
        ]);

        Sanctum::actingAs($reporter);

        $this->getJson("/api/tickets/{$ticket->id}")
            ->assertOk()
            ->assertJsonPath('data.version', 1)
            ->assertJsonStructure([
                'data' => ['id', 'status', 'version', 'logs', 'comments'],
            ]);
    }

    public function test_reporter_can_comment_on_own_ticket(): void
    {
        $reporter = User::factory()->reporter()->create();
        $ticket = Ticket::factory()->create(['reporter_id' => $reporter->id]);

        Sanctum::actingAs($reporter);

        $this->postJson("/api/tickets/{$ticket->id}/comments", [
            'message' => 'Apakah sudah ada progres?',
        ])->assertCreated()->assertJsonPath('success', true);

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $reporter->id,
            'message' => 'Apakah sudah ada progres?',
        ]);
    }
}
