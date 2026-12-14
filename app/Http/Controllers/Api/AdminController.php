<?php

namespace App\Http\Controllers\Api;

use App\Enums\TicketCategory;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechnicianRequest;
use App\Http\Resources\TicketLogResource;
use App\Http\Resources\TicketResource;
use App\Http\Resources\UserResource;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Global KPI summary, recent audit trail, and newest tickets.
     */
    public function dashboard(): JsonResponse
    {
        $stats = [
            'total' => Ticket::query()->count(),
            'open' => Ticket::query()->where('status', TicketStatus::Open->value)->count(),
            'in_progress' => Ticket::query()->where('status', TicketStatus::InProgress->value)->count(),
            'resolved' => Ticket::query()->where('status', TicketStatus::Resolved->value)->count(),
            'sla_overdue' => Ticket::query()->overdue()->count(),
            'by_category' => [
                TicketCategory::Gedung->value => Ticket::query()->where('category', TicketCategory::Gedung->value)->count(),
                TicketCategory::It->value => Ticket::query()->where('category', TicketCategory::It->value)->count(),
            ],
        ];

        $recentLogs = TicketLog::query()
            ->with(['ticket', 'actor'])
            ->orderByDesc('id')
            ->limit(8)
            ->get();

        $recentTickets = Ticket::query()
            ->with(['reporter', 'technician'])
            ->orderByDesc('id')
            ->limit(5)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Ringkasan dashboard admin berhasil diambil.',
            'data' => [
                'stats' => $stats,
                'recent_logs' => TicketLogResource::collection($recentLogs)->resolve(),
                'recent_tickets' => TicketResource::collection($recentTickets)->resolve(),
            ],
        ]);
    }

    /**
     * Performance recap for every technician.
     */
    public function techniciansPerformance(Request $request): JsonResponse
    {
        $technicians = User::query()
            ->where('role', UserRole::Teknisi->value)
            ->with([
                'ticketsAssigned' => fn ($query) => $query
                    ->with(['reporter', 'technician'])
                    ->orderByDesc('updated_at'),
            ])
            ->orderBy('name')
            ->get();

        $data = $technicians->map(function (User $technician) use ($request): array {
            $assigned = $technician->ticketsAssigned;
            $resolved = $assigned->filter(fn (Ticket $ticket) => $ticket->status === TicketStatus::Resolved);
            $inProgress = $assigned->filter(fn (Ticket $ticket) => $ticket->status === TicketStatus::InProgress);

            $slaMet = $resolved->filter(
                fn (Ticket $ticket) => $ticket->sla_deadline !== null
                    && $ticket->updated_at !== null
                    && $ticket->updated_at->lessThanOrEqualTo($ticket->sla_deadline)
            )->count();

            return [
                'technician' => (new UserResource($technician))->resolve($request),
                'total_handled' => $assigned->count(),
                'in_progress' => $inProgress->count(),
                'resolved' => $resolved->count(),
                'sla_met' => $slaMet,
                'resolved_tickets' => TicketResource::collection($resolved->values())->resolve($request),
                'all_tickets' => TicketResource::collection($assigned->values())->resolve($request),
            ];
        });

        return response()->json([
            'success' => true,
            'message' => 'Rekap kinerja teknisi berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * Global audit trail across all tickets.
     */
    public function auditTrail(Request $request): JsonResponse
    {
        $filters = $request->validate([
            'ticket_id' => ['nullable', 'integer'],
            'limit' => ['nullable', 'integer', 'min:1', 'max:200'],
        ]);

        $logs = TicketLog::query()
            ->with(['ticket', 'actor'])
            ->when(! empty($filters['ticket_id']), fn ($query) => $query->where('ticket_id', (int) $filters['ticket_id']))
            ->orderByDesc('id')
            ->limit($filters['limit'] ?? 50)
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Audit trail global berhasil diambil.',
            'data' => TicketLogResource::collection($logs)->resolve(),
        ]);
    }

    /**
     * List technician accounts with workload counts.
     */
    public function technicians(): JsonResponse
    {
        $technicians = User::query()
            ->where('role', UserRole::Teknisi->value)
            ->withCount('ticketsAssigned as total_handled')
            ->withCount([
                'ticketsAssigned as resolved_count' => fn ($query) => $query
                    ->where('status', TicketStatus::Resolved->value),
            ])
            ->withCount([
                'ticketsAssigned as in_progress_count' => fn ($query) => $query
                    ->where('status', TicketStatus::InProgress->value),
            ])
            ->orderBy('name')
            ->get();

        $data = $technicians->map(fn (User $technician) => [
            'technician' => (new UserResource($technician))->resolve(),
            'total_handled' => $technician->total_handled,
            'resolved_count' => $technician->resolved_count,
            'in_progress_count' => $technician->in_progress_count,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Daftar akun teknisi berhasil diambil.',
            'data' => $data,
        ]);
    }

    /**
     * Create a new technician account (admins never create reporters).
     */
    public function storeTechnician(StoreTechnicianRequest $request): JsonResponse
    {
        $validated = $request->validated();

        $technician = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Teknisi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Akun teknisi berhasil dibuat.',
            'data' => new UserResource($technician),
        ], 201);
    }
}
