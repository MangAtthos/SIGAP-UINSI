<?php

namespace App\Http\Controllers\Web;

use App\Enums\TicketCategory;
use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTechnicianRequest;
use App\Models\Ticket;
use App\Models\TicketLog;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class AdminController extends Controller
{
    /**
     * Global KPI summary, newest audit entries, and newest tickets.
     */
    public function dashboard(): View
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

        return view('admin.dashboard', compact('stats', 'recentLogs', 'recentTickets'));
    }

    /**
     * All tickets with an optional status filter.
     */
    public function tickets(Request $request, TicketService $service): View
    {
        $status = $request->query('status');
        $status = in_array($status, array_column(TicketStatus::cases(), 'value'), true) ? $status : null;

        $tickets = $service->listFor(
            $request->user(),
            $status !== null ? ['status' => $status] : [],
        );

        return view('admin.tickets', [
            'tickets' => $tickets,
            'statusFilter' => $status,
        ]);
    }

    /**
     * Performance recap for every technician.
     */
    public function performance(): View
    {
        $technicians = $this->techniciansWithTickets();

        $rows = $technicians->map(function (User $technician): array {
            $assigned = $technician->ticketsAssigned;
            $resolved = $assigned->filter(fn (Ticket $ticket): bool => $ticket->status === TicketStatus::Resolved);
            $inProgress = $assigned->filter(fn (Ticket $ticket): bool => $ticket->status === TicketStatus::InProgress);

            $slaMet = $resolved->filter(
                fn (Ticket $ticket): bool => $ticket->sla_deadline !== null
                    && $ticket->updated_at !== null
                    && $ticket->updated_at->lessThanOrEqualTo($ticket->sla_deadline)
            )->count();

            return [
                'technician' => $technician,
                'total_handled' => $assigned->count(),
                'in_progress' => $inProgress->count(),
                'resolved' => $resolved->count(),
                'sla_met' => $slaMet,
                'all_tickets' => $assigned->values(),
            ];
        });

        return view('admin.performance', ['rows' => $rows]);
    }

    /**
     * Global audit trail across all tickets.
     */
    public function audit(): View
    {
        $logs = TicketLog::query()
            ->with(['ticket', 'actor'])
            ->orderByDesc('id')
            ->limit(100)
            ->get();

        return view('admin.audit', ['logs' => $logs]);
    }

    /**
     * Technician accounts with workload counts.
     */
    public function technicians(): View
    {
        return view('admin.technicians', ['rows' => $this->technicianRows()]);
    }

    /**
     * Create a technician account and return to the account list.
     */
    public function storeTechnician(StoreTechnicianRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => UserRole::Teknisi,
        ]);

        return redirect()
            ->route('admin.technicians')
            ->with('status_title', 'Akun teknisi dibuat')
            ->with('status', 'Akun teknisi berhasil dibuat.');
    }

    /**
     * Render the assign-technician modal for a ticket.
     */
    public function assignForm(Ticket $ticket): View|JsonResponse
    {
        $rows = $this->technicianRows();

        if (request()->expectsJson()) {
            return response()->json([
                'title' => 'Assign Teknisi — Tiket #'.$ticket->id,
                'html' => view('partials.assign-form', ['ticket' => $ticket, 'rows' => $rows])->render(),
            ]);
        }

        return view('partials.assign-form', ['ticket' => $ticket, 'rows' => $rows]);
    }

    /**
     * Technicians eager-loaded with every ticket they have handled.
     *
     * @return Collection<int, User>
     */
    private function techniciansWithTickets(): Collection
    {
        return User::query()
            ->where('role', UserRole::Teknisi->value)
            ->with([
                'ticketsAssigned' => fn ($query) => $query
                    ->with(['reporter', 'technician'])
                    ->orderByDesc('updated_at'),
            ])
            ->orderBy('name')
            ->get();
    }

    /**
     * Technician rows with handled / resolved / in-progress totals.
     *
     * @return Collection<int, array{technician: User, total_handled: int, resolved_count: int, in_progress_count: int}>
     */
    private function technicianRows(): Collection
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

        return $technicians->map(fn (User $technician): array => [
            'technician' => $technician,
            'total_handled' => $technician->total_handled,
            'resolved_count' => $technician->resolved_count,
            'in_progress_count' => $technician->in_progress_count,
        ]);
    }
}
