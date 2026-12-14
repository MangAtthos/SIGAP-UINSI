<?php

namespace Database\Seeders;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::factory()->admin()->create([
            'name' => 'Admin Gerai Aduan',
            'email' => 'admin@sigap.uinsi.ac.id',
            'password' => 'password',
        ]);

        $pelapor = User::factory()->reporter()->create([
            'name' => 'Ahmad Fauzi',
            'email' => 'pelapor@sigap.uinsi.ac.id',
            'password' => 'password',
        ]);

        $teknisiA = User::factory()->technician()->create([
            'name' => 'Budi Santoso (Teknisi A)',
            'email' => 'teknisi.a@sigap.uinsi.ac.id',
            'password' => 'password',
        ]);

        $teknisiB = User::factory()->technician()->create([
            'name' => 'Citra Dewi (Teknisi B)',
            'email' => 'teknisi.b@sigap.uinsi.ac.id',
            'password' => 'password',
        ]);

        $this->seedTickets($pelapor, $teknisiA, $teknisiB, $admin);
    }

    /**
     * Seed realistic UINSI Samarinda facility/IT tickets with audit trail and comments.
     */
    private function seedTickets(User $pelapor, User $teknisiA, User $teknisiB, User $admin): void
    {
        $openItUrgent = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => null,
            'title' => 'Tidak bisa login SIAKAD UINSI',
            'description' => 'Halaman login SIAKAD menampilkan "invalid credentials" padahal NIM dan password benar. NIM: 2101010101.',
            'location' => 'Online / SIAKAD',
            'category' => TicketCategory::It,
            'priority' => TicketPriority::Urgent,
            'status' => TicketStatus::Open,
            'attachment_path' => null,
            'sla_deadline' => now()->addHours(TicketPriority::Urgent->slaHours()),
            'version' => 1,
        ]);
        $this->recordLog($openItUrgent, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');
        TicketComment::create([
            'ticket_id' => $openItUrgent->id,
            'user_id' => $admin->id,
            'message' => 'Terima kasih, laporan sedang kami teruskan ke tim IT.',
        ]);

        $openGedungHigh = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => null,
            'title' => 'AC ruang kelas Gedung B tidak dingin',
            'description' => 'AC di ruang B-203 hanya mengeluarkan angin, tidak dingin. Mengganggu perkuliahan.',
            'location' => 'Gedung B - Ruang B-203',
            'category' => TicketCategory::Gedung,
            'priority' => TicketPriority::High,
            'status' => TicketStatus::Open,
            'attachment_path' => null,
            'sla_deadline' => now()->addHours(TicketPriority::High->slaHours()),
            'version' => 1,
        ]);
        $this->recordLog($openGedungHigh, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');

        $overdueGedung = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => null,
            'title' => 'Lampu koridor lantai 2 mati',
            'description' => 'Lampu koridor Gedung A lantai 2 mati sejak dua hari lalu dan gelap saat malam.',
            'location' => 'Gedung A - Lantai 2',
            'category' => TicketCategory::Gedung,
            'priority' => TicketPriority::Medium,
            'status' => TicketStatus::Open,
            'attachment_path' => null,
            'sla_deadline' => now()->subHours(3),
            'version' => 1,
        ]);
        $this->recordLog($overdueGedung, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');

        $inProgressIt = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => $teknisiA->id,
            'title' => 'WiFi perpustakaan sering terputus',
            'description' => 'Koneksi WiFi di lantai 2 perpustakaan sering terputus setiap 5 menit.',
            'location' => 'Perpustakaan UINSI',
            'category' => TicketCategory::It,
            'priority' => TicketPriority::Medium,
            'status' => TicketStatus::InProgress,
            'attachment_path' => null,
            'sla_deadline' => now()->addHours(TicketPriority::Medium->slaHours()),
            'version' => 2,
        ]);
        $this->recordLog($inProgressIt, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');
        $this->recordLog($inProgressIt, $teknisiA, TicketStatus::Open, TicketStatus::InProgress, 'Tiket diklaim oleh Teknisi A.');
        TicketComment::create([
            'ticket_id' => $inProgressIt->id,
            'user_id' => $teknisiA->id,
            'message' => 'Saya sedang mengecek access point di lantai 2, mohon ditunggu.',
        ]);

        $resolvedByA = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => $teknisiA->id,
            'title' => 'Proyektor ruang seminar tidak menyala',
            'description' => 'Proyektor di ruang seminar tidak menyala saat digunakan untuk rapat.',
            'location' => 'Gedung A - Ruang Seminar',
            'category' => TicketCategory::Gedung,
            'priority' => TicketPriority::High,
            'status' => TicketStatus::Resolved,
            'attachment_path' => null,
            'sla_deadline' => now()->subDay(),
            'version' => 3,
        ]);
        $this->recordLog($resolvedByA, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');
        $this->recordLog($resolvedByA, $teknisiA, TicketStatus::Open, TicketStatus::InProgress, 'Tiket diklaim oleh Teknisi A.');
        $this->recordLog($resolvedByA, $teknisiA, TicketStatus::InProgress, TicketStatus::Resolved, 'Kabel proyektor diganti, proyektor berfungsi normal.');

        $resolvedByB = Ticket::create([
            'reporter_id' => $pelapor->id,
            'technician_id' => $teknisiB->id,
            'title' => 'Printer laboratorium komputer error',
            'description' => 'Printer di laboratorium komputer menampilkan error paper jam meski tidak ada kertas tersangkut.',
            'location' => 'Laboratorium Komputer',
            'category' => TicketCategory::It,
            'priority' => TicketPriority::Low,
            'status' => TicketStatus::Resolved,
            'attachment_path' => null,
            'sla_deadline' => now()->subHours(10),
            'version' => 3,
        ]);
        $this->recordLog($resolvedByB, $pelapor, null, TicketStatus::Open, 'Laporan dibuat oleh pelapor.');
        $this->recordLog($resolvedByB, $teknisiB, TicketStatus::Open, TicketStatus::InProgress, 'Tiket diklaim oleh Teknisi B.');
        $this->recordLog($resolvedByB, $teknisiB, TicketStatus::InProgress, TicketStatus::Resolved, 'Sensor kertas dibersihkan, printer kembali normal.');
    }

    /**
     * Append one audit-trail entry for a status change.
     */
    private function recordLog(Ticket $ticket, User $actor, ?TicketStatus $oldStatus, TicketStatus $newStatus, string $note): void
    {
        TicketLog::create([
            'ticket_id' => $ticket->id,
            'actor_id' => $actor->id,
            'old_status' => $oldStatus?->value,
            'new_status' => $newStatus->value,
            'note' => $note,
        ]);
    }
}
