<?php

namespace App\Http\Resources;

use App\Enums\TicketStatus;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

/**
 * @mixin Ticket
 */
class TicketResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $status = $this->status instanceof TicketStatus ? $this->status : TicketStatus::from($this->status);

        return [
            'id' => $this->id,
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'category' => is_object($this->category) ? $this->category->value : $this->category,
            'priority' => is_object($this->priority) ? $this->priority->value : $this->priority,
            'status' => $status->value,
            'attachment_path' => $this->attachment_path,
            'attachment_url' => $this->attachment_path
                ? Storage::disk('public')->url($this->attachment_path)
                : null,
            'sla_deadline' => $this->sla_deadline?->toIso8601String(),
            'is_sla_overdue' => $this->sla_deadline !== null
                && $status !== TicketStatus::Resolved
                && $this->sla_deadline->isPast(),
            'version' => $this->version,
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
            'reporter' => new UserResource($this->whenLoaded('reporter')),
            'technician' => new UserResource($this->whenLoaded('technician')),
            'logs' => TicketLogResource::collection($this->whenLoaded('logs')),
            'comments' => TicketCommentResource::collection($this->whenLoaded('comments')),
        ];
    }
}
