<?php

namespace Tests\Feature;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAppTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_authenticates_and_redirects_by_role(): void
    {
        $admin = User::factory()->admin()->create(['email' => 'admin@example.test']);

        $this->post(route('login.store'), [
            'email' => $admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('status_title', 'Login berhasil');

        $this->assertAuthenticatedAs($admin);
    }

    public function test_guest_auth_page_renders_the_live_clock_and_notification_assets(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee('data-live-clock', false)
            ->assertSee('assets/css/notifications.css', false)
            ->assertSee('assets/js/notifications.js', false);
    }

    public function test_logout_flashes_a_goodbye_notice(): void
    {
        $user = User::factory()->reporter()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'))
            ->assertSessionHas('status_title', 'Logout berhasil');

        $this->assertGuest();
    }

    public function test_login_failure_returns_validation_error(): void
    {
        User::factory()->reporter()->create(['email' => 'pelapor@example.test']);

        $this->from(route('login'))
            ->post(route('login.store'), [
                'email' => 'pelapor@example.test',
                'password' => 'salah',
            ])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');
    }

    public function test_public_registration_creates_a_reporter_and_signs_in(): void
    {
        $this->post(route('register.store'), [
            'name' => 'Pelapor Baru',
            'email' => 'pelapor.baru@example.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('pelapor.create'))
            ->assertSessionHas('status_title', 'Pendaftaran berhasil');

        $user = User::query()->where('email', 'pelapor.baru@example.test')->firstOrFail();

        $this->assertSame(UserRole::Pelapor, $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('pelapor.active'))->assertRedirect(route('login'));
    }

    public function test_reporter_pages_render(): void
    {
        $reporter = User::factory()->reporter()->create();

        $this->actingAs($reporter)->get(route('pelapor.create'))->assertOk()->assertSee('Formulir laporan');
        $this->actingAs($reporter)->get(route('pelapor.active'))->assertOk()->assertSee('Laporan berjalan');
        $this->actingAs($reporter)->get(route('pelapor.history'))->assertOk()->assertSee('Arsip selesai');
    }

    public function test_reporter_create_page_shows_attachment_preview_markup(): void
    {
        $reporter = User::factory()->reporter()->create();

        $this->actingAs($reporter)
            ->get(route('pelapor.create'))
            ->assertOk()
            ->assertSee('ticketAttachmentPreviewWrap', false)
            ->assertSee('ticketAttachmentPreview', false)
            ->assertSee('ticketAttachmentRemove', false)
            ->assertSee('Pratinjau foto')
            ->assertSee('ticket-attachment-preview.js', false);
    }

    public function test_reporter_cannot_open_admin_pages(): void
    {
        $reporter = User::factory()->reporter()->create();

        $this->actingAs($reporter)->get(route('admin.dashboard'))->assertForbidden();
    }

    public function test_reporter_creates_a_ticket_through_the_form(): void
    {
        $reporter = User::factory()->reporter()->create();

        $this->actingAs($reporter)
            ->post(route('pelapor.store'), [
                'title' => 'AC ruang kelas tidak dingin',
                'description' => 'AC hanya mengeluarkan angin.',
                'location' => 'Gedung B - Ruang B-203',
                'category' => 'GEDUNG',
                'priority' => 'HIGH',
            ])
            ->assertRedirect(route('pelapor.active'));

        $this->assertDatabaseHas('tickets', [
            'reporter_id' => $reporter->id,
            'title' => 'AC ruang kelas tidak dingin',
            'status' => TicketStatus::Open->value,
        ]);
    }

    public function test_technician_and_admin_pages_render(): void
    {
        $technician = User::factory()->technician()->create();
        $admin = User::factory()->admin()->create();

        $this->actingAs($technician)->get(route('teknisi.queue'))->assertOk()->assertSee('Antrean penanganan');
        $this->actingAs($technician)->get(route('teknisi.overdue'))->assertOk()->assertSee('Melewati batas waktu');
        $this->actingAs($technician)->get(route('teknisi.history'))->assertOk()->assertSee('Sudah diselesaikan');

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Audit Trail Terbaru');
        $this->actingAs($admin)->get(route('admin.tickets'))->assertOk()->assertSee('Daftar seluruh tiket');
        $this->actingAs($admin)->get(route('admin.performance'))->assertOk()->assertSee('Rekap per teknisi');
        $this->actingAs($admin)->get(route('admin.audit'))->assertOk()->assertSee('Riwayat perubahan status');
        $this->actingAs($admin)->get(route('admin.technicians'))->assertOk()->assertSee('Tambah Akun Teknisi');
    }

    public function test_technician_claims_a_ticket_via_web_form(): void
    {
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        $this->actingAs($technician)
            ->patch(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
            ])
            ->assertRedirect();

        $fresh = $ticket->fresh();
        $this->assertSame(TicketStatus::InProgress, $fresh->status);
        $this->assertSame($technician->id, $fresh->technician_id);
        $this->assertSame(2, $fresh->version);
    }

    public function test_admin_assigns_a_technician_via_web_form(): void
    {
        $admin = User::factory()->admin()->create();
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        $this->actingAs($admin)
            ->patch(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
                'technician_id' => $technician->id,
            ])
            ->assertRedirect();

        $fresh = $ticket->fresh();
        $this->assertSame(TicketStatus::InProgress, $fresh->status);
        $this->assertSame($technician->id, $fresh->technician_id);
    }

    public function test_admin_creates_a_technician_account(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->post(route('admin.technicians.store'), [
                'name' => 'Teknisi Baru',
                'email' => 'teknisi.baru@example.test',
                'password' => 'password123',
            ])
            ->assertRedirect(route('admin.technicians'));

        $this->assertDatabaseHas('users', [
            'email' => 'teknisi.baru@example.test',
            'role' => UserRole::Teknisi->value,
        ]);
    }

    public function test_ticket_modal_returns_json_fragment(): void
    {
        $admin = User::factory()->admin()->create();
        $ticket = Ticket::factory()->open()->create();

        $this->actingAs($admin)
            ->getJson(route('tickets.show', $ticket))
            ->assertOk()
            ->assertJsonPath('title', '#'.$ticket->id.' — '.$ticket->title)
            ->assertJsonStructure(['title', 'html']);
    }

    public function test_comment_through_ajax_returns_refreshed_fragment(): void
    {
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create();

        $this->actingAs($technician)
            ->postJson(route('tickets.comment', $ticket), ['message' => 'Sedang dicek.'])
            ->assertOk()
            ->assertJsonPath('message', 'Komentar berhasil dikirim.')
            ->assertJsonStructure(['title', 'html', 'message']);

        $this->assertDatabaseHas('ticket_comments', [
            'ticket_id' => $ticket->id,
            'user_id' => $technician->id,
            'message' => 'Sedang dicek.',
        ]);
    }

    public function test_status_update_without_json_redirects_back_and_flashes_success(): void
    {
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        $this->actingAs($technician)
            ->from(route('teknisi.queue'))
            ->patch(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
            ])
            ->assertRedirect(route('teknisi.queue'))
            ->assertSessionHas('status_title', 'Tiket mulai dikerjakan')
            ->assertSessionHas('status', 'Tiket #'.$ticket->id.' mulai dikerjakan.')
            ->assertSessionHas('open_ticket', $ticket->id);
    }

    public function test_admin_assignment_flashes_assignment_message(): void
    {
        $admin = User::factory()->admin()->create();
        $technician = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        $this->actingAs($admin)
            ->patchJson(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
                'technician_id' => $technician->id,
            ])
            ->assertOk()
            ->assertJsonPath('message', 'Tiket berhasil di-assign ke teknisi.');
    }

    public function test_stale_status_update_returns_conflict_json(): void
    {
        $techA = User::factory()->technician()->create();
        $techB = User::factory()->technician()->create();
        $ticket = Ticket::factory()->open()->create(['version' => 1]);

        $this->actingAs($techA)
            ->patchJson(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
            ])
            ->assertOk();

        $this->actingAs($techB)
            ->patchJson(route('tickets.status', $ticket), [
                'new_status' => TicketStatus::InProgress->value,
                'version' => 1,
            ])
            ->assertStatus(409)
            ->assertJsonPath('success', false)
            ->assertJsonPath('data.current_version', 2);
    }
}
