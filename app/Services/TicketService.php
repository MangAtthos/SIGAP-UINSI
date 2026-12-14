<?php

namespace App\Services;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Exceptions\TicketVersionConflictException;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Throwable;

class TicketService
{
    /**
     * Create a ticket and its initial audit-trail entry in one ACID transaction.
     *
     * @param  array<string, mixed>  $data
     */
    public function create(User $reporter, array $data, ?UploadedFile $attachment = null): Ticket
    {
        $storedPath = $attachment?->store('tickets', 'public');

        try {
            $ticket = DB::transaction(function () use ($reporter, $data, $storedPath): Ticket {
                $priority = TicketPriority::from($data['priority']);

                $ticket = Ticket::create([
                    'reporter_id' => $reporter->id,
                    'technician_id' => null,
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'location' => $data['location'],
                    'category' => TicketCategory::from($data['category']),
                    'priority' => $priority,
                    'status' => TicketStatus::Open,
                    'attachment_path' => $storedPath,
                    'sla_deadline' => now()->addHours($priority->slaHours()),
                    'version' => 1,
                ]);

                TicketLog::create([
                    'ticket_id' => $ticket->id,
                    'actor_id' => $reporter->id,
                    'old_status' => null,
                    'new_status' => TicketStatus::Open->value,
                    'note' => 'Laporan dibuat oleh pelapor.',
                ]);

                return $ticket;
            });
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('public')->delete($storedPath);
            }

            throw $exception;
        }

        return $ticket->load(['reporter', 'technician']);
    }

    /**
     * List tickets according to the requester's role and the given filters.
     *
     * @param  array<string, mixed>  $filters
     * @return Collection<int, Ticket>
     */
    public function listFor(User $user, array $filters = []): Collection
    {
        $query = Ticket::query()
            ->with(['reporter', 'technician'])
            ->orderByDesc('created_at')
            ->orderByDesc('id');

        if ($user->isReporter()) {
            $query->where('reporter_id', $user->id);
        } elseif ($user->isTechnician()) {
            $query->where(function (Builder $inner) use ($user): void {
                $inner->whereIn('status', [
                    TicketStatus::Open->value,
                    TicketStatus::InProgress->value,
                ])->orWhere(function (Builder $resolved) use ($user): void {
                    $resolved->where('status', TicketStatus::Resolved->value)
                        ->where('technician_id', $user->id);
                });
            });
        }

        $this->applyFilters($query, $filters);

        return $query->get();
    }

    /**
     * Append a comment to a ticket.
     */
    public function addComment(Ticket $ticket, User $author, string $message): TicketComment
    {
        if (! $ticket->isVisibleTo($author)) {
            throw new AuthorizationException('Anda tidak berhak mengomentari tiket ini.');
        }

        return $ticket->comments()->create([
            'user_id' => $author->id,
            'message' => $message,
        ])->load('user');
    }

    /**
     * Change ticket status with an atomic, optimistic-locking guarded update.
     *
     * @param  array<string, mixed>  $data
     */
    public function updateStatus(Ticket $ticket, User $actor, array $data): Ticket
    {
        return DB::transaction(function () use ($ticket, $actor, $data): Ticket {
            $current = Ticket::query()
                ->whereKey($ticket->id)
                ->lockForUpdate()
                ->firstOrFail();

            $clientVersion = (int) $data['version'];

            if ($current->version !== $clientVersion) {
                throw new TicketVersionConflictException($current->version);
            }

            $newStatus = TicketStatus::from($data['new_status']);

            if (! $current->status->canTransitionTo($newStatus)) {
                throw ValidationException::withMessages([
                    'new_status' => [
                        "Transisi status dari {$current->status->value} ke {$newStatus->value} tidak diizinkan.",
                    ],
                ]);
            }

            $this->ensureActorHandlesTicket($current, $actor);

            $technicianId = $this->resolveTechnicianId($current, $actor, $newStatus, $data);

            $affectedRows = Ticket::query()
                ->whereKey($current->id)
                ->where('version', $clientVersion)
                ->update([
                    'status' => $newStatus->value,
                    'technician_id' => $technicianId,
                    'version' => DB::raw('version + 1'),
                    'updated_at' => now(),
                ]);

            if ($affectedRows === 0) {
                $latestVersion = Ticket::query()->whereKey($current->id)->value('version');

                throw new TicketVersionConflictException(is_int($latestVersion) ? $latestVersion : null);
            }

            TicketLog::create([
                'ticket_id' => $current->id,
                'actor_id' => $actor->id,
                'old_status' => $current->status->value,
                'new_status' => $newStatus->value,
                'note' => $data['note'] ?? $this->defaultStatusNote($actor, $newStatus, $technicianId),
            ]);

            return $current->fresh(['reporter', 'technician', 'logs.actor', 'comments.user']);
        });
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    private function applyFilters(Builder $query, array $filters): void
    {
        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['category'])) {
            $query->where('category', $filters['category']);
        }

        if (! empty($filters['priority'])) {
            $query->where('priority', $filters['priority']);
        }

        if (! empty($filters['technician_id'])) {
            $query->where('technician_id', (int) $filters['technician_id']);
        }

        if (! empty($filters['reporter_id'])) {
            $query->where('reporter_id', (int) $filters['reporter_id']);
        }

        if (filter_var($filters['sla_overdue'] ?? false, FILTER_VALIDATE_BOOLEAN)) {
            $query->overdue();
        }
    }

    /**
     * Prevent a technician from resolving a ticket handled by another technician.
     */
    private function ensureActorHandlesTicket(Ticket $ticket, User $actor): void
    {
        if (
            $actor->isTechnician()
            && $ticket->technician_id !== null
            && $ticket->technician_id !== $actor->id
        ) {
            throw new AuthorizationException('Tiket ini sedang ditangani oleh teknisi lain.');
        }
    }

    /**
     * @param  array<string, mixed>  $data
     */
    private function resolveTechnicianId(
        Ticket $ticket,
        User $actor,
        TicketStatus $newStatus,
        array $data,
    ): ?int {
        if ($newStatus !== TicketStatus::InProgress) {
            return $ticket->technician_id;
        }

        if ($actor->isTechnician()) {
            return $actor->id;
        }

        return isset($data['technician_id']) ? (int) $data['technician_id'] : $ticket->technician_id;
    }

    private function defaultStatusNote(User $actor, TicketStatus $newStatus, ?int $technicianId): string
    {
        if ($newStatus === TicketStatus::InProgress) {
            if ($actor->isAdmin()) {
                $technicianName = $technicianId !== null
                    ? User::query()->whereKey($technicianId)->value('name')
                    : 'teknisi';

                return "Tiket ditugaskan oleh admin kepada {$technicianName}.";
            }

            return "Tiket diklaim oleh {$actor->name}.";
        }

        return "Tiket diselesaikan oleh {$actor->name}.";
    }
}
