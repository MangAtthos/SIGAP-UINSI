<?php

namespace App\Http\Controllers\Api;

use App\Enums\TicketCategory;
use App\Enums\TicketPriority;
use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Http\Resources\TicketResource;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TicketController extends Controller
{
    /**
     * List tickets scoped to the authenticated user's role and optional filters.
     */
    public function index(Request $request, TicketService $service): JsonResponse
    {
        $filters = $request->validate([
            'status' => ['nullable', Rule::enum(TicketStatus::class)],
            'category' => ['nullable', Rule::enum(TicketCategory::class)],
            'priority' => ['nullable', Rule::enum(TicketPriority::class)],
            'sla_overdue' => ['nullable', 'boolean'],
            'technician_id' => ['nullable', 'integer'],
            'reporter_id' => ['nullable', 'integer'],
        ]);

        $tickets = $service->listFor($request->user(), $filters);

        return response()->json([
            'success' => true,
            'message' => 'Daftar tiket berhasil diambil.',
            'data' => TicketResource::collection($tickets),
        ]);
    }

    /**
     * Show a single ticket with its audit trail and comments.
     */
    public function show(Request $request, Ticket $ticket): JsonResponse
    {
        if (! $ticket->isVisibleTo($request->user())) {
            throw new AuthorizationException('Anda tidak berhak mengakses tiket ini.');
        }

        $ticket->load(['reporter', 'technician', 'logs.actor', 'comments.user']);

        return response()->json([
            'success' => true,
            'message' => 'Detail tiket berhasil diambil.',
            'data' => new TicketResource($ticket),
        ]);
    }

    /**
     * Create a ticket from a reporter, optionally with an evidence photo.
     */
    public function store(StoreTicketRequest $request, TicketService $service): JsonResponse
    {
        $ticket = $service->create(
            $request->user(),
            $request->safe()->except('attachment'),
            $request->file('attachment'),
        );

        return response()->json([
            'success' => true,
            'message' => 'Tiket berhasil dibuat. SLA telah dihitung otomatis.',
            'data' => new TicketResource($ticket),
        ], 201);
    }

    /**
     * Change ticket status / assign a technician using optimistic locking.
     */
    public function updateStatus(
        UpdateTicketStatusRequest $request,
        Ticket $ticket,
        TicketService $service,
    ): JsonResponse {
        $ticket = $service->updateStatus($ticket, $request->user(), $request->validated());

        return response()->json([
            'success' => true,
            'message' => 'Status tiket berhasil diperbarui.',
            'data' => new TicketResource($ticket),
        ]);
    }
}
