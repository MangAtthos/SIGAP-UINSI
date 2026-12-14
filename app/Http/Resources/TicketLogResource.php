<?php

namespace App\Http\Resources;

use App\Models\TicketLog;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin TicketLog
 */
class TicketLogResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'ticket_id' => $this->ticket_id,
            'old_status' => $this->old_status,
            'new_status' => $this->new_status,
            'note' => $this->note,
            'created_at' => $this->created_at?->toIso8601String(),
            'actor' => new UserResource($this->whenLoaded('actor')),
            'ticket' => $this->whenLoaded('ticket', fn (): array => [
                'id' => $this->ticket->id,
                'title' => $this->ticket->title,
                'status' => is_object($this->ticket->status) ? $this->ticket->status->value : $this->ticket->status,
            ]),
        ];
    }
}
