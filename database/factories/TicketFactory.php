<?php

namespace Database\Factories;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Ticket>
 */
class TicketFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $priority = fake()->randomElement(TicketPriority::cases());

        return [
            'reporter_id' => User::factory()->reporter(),
            'technician_id' => null,
            'title' => fake()->sentence(5),
            'description' => fake()->paragraph(),
            'location' => fake()->randomElement([
                'Gedung A - Lantai 1',
                'Gedung B - Ruang Dosen',
                'Perpustakaan UINSI',
                'Online / SIAKAD',
                'Laboratorium Komputer',
            ]),
            'category' => fake()->randomElement(TicketCategory::cases()),
            'priority' => $priority,
            'status' => TicketStatus::Open,
            'attachment_path' => null,
            'sla_deadline' => now()->addHours($priority->slaHours()),
            'version' => 1,
        ];
    }

    public function open(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::Open,
            'technician_id' => null,
        ]);
    }

    public function inProgress(User $technician): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::InProgress,
            'technician_id' => $technician->id,
        ]);
    }

    public function resolved(User $technician): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::Resolved,
            'technician_id' => $technician->id,
        ]);
    }

    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => TicketStatus::Open,
            'sla_deadline' => now()->subHours(6),
        ]);
    }
}
