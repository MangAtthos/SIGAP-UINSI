<?php

namespace App\Models;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use Database\Factories\TicketFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'reporter_id',
    'technician_id',
    'title',
    'description',
    'location',
    'category',
    'priority',
    'status',
    'attachment_path',
    'sla_deadline',
    'version',
])]
class Ticket extends Model
{
    /** @use HasFactory<TicketFactory> */
    use HasFactory;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'category' => TicketCategory::class,
            'priority' => TicketPriority::class,
            'status' => TicketStatus::class,
            'sla_deadline' => 'datetime',
            'version' => 'integer',
        ];
    }

    /**
     * The reporter who created the ticket.
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * The technician currently handling the ticket.
     */
    public function technician(): BelongsTo
    {
        return $this->belongsTo(User::class, 'technician_id');
    }

    /**
     * Audit-trail entries for the ticket.
     */
    public function logs(): HasMany
    {
        return $this->hasMany(TicketLog::class)->orderBy('created_at')->orderBy('id');
    }

    /**
     * Conversation comments for the ticket.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class)->orderBy('created_at')->orderBy('id');
    }

    /**
     * Whether the ticket has passed its SLA deadline without being resolved.
     */
    public function isSlaOverdue(): bool
    {
        return $this->sla_deadline !== null
            && $this->status !== TicketStatus::Resolved
            && $this->sla_deadline->isPast();
    }

    /**
     * Whether the given user may view and comment on this ticket.
     */
    public function isVisibleTo(User $user): bool
    {
        if ($user->isAdmin() || $user->isTechnician()) {
            return true;
        }

        return $this->reporter_id === $user->id;
    }

    /**
     * Filter by ticket status.
     */
    public function scopeWithStatus(Builder $query, TicketStatus|string $status): Builder
    {
        return $query->where('status', $status instanceof TicketStatus ? $status->value : $status);
    }

    /**
     * Only tickets whose SLA deadline has already passed.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query
            ->where('status', '!=', TicketStatus::Resolved->value)
            ->where('sla_deadline', '<', now());
    }
}
