<?php

namespace App\Http\Controllers\Web;

use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Services\TicketService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TeknisiController extends Controller
{
    /**
     * The working queue: OPEN and IN_PROGRESS tickets.
     */
    public function queue(Request $request, TicketService $service): View
    {
        $tickets = $service->listFor($request->user())
            ->filter(fn ($ticket): bool => in_array($ticket->status, [TicketStatus::Open, TicketStatus::InProgress], true))
            ->values();

        $openCount = $tickets->filter(fn ($ticket): bool => $ticket->status === TicketStatus::Open)->count();
        $progressCount = $tickets->filter(fn ($ticket): bool => $ticket->status === TicketStatus::InProgress)->count();

        return view('teknisi.queue', [
            'tickets' => $tickets,
            'openCount' => $openCount,
            'progressCount' => $progressCount,
        ]);
    }

    /**
     * Tickets that have passed their SLA deadline.
     */
    public function overdue(Request $request, TicketService $service): View
    {
        $tickets = $service->listFor($request->user(), ['sla_overdue' => true]);

        return view('teknisi.overdue', ['tickets' => $tickets]);
    }

    /**
     * Tickets this technician already resolved.
     */
    public function history(Request $request, TicketService $service): View
    {
        $tickets = $service->listFor($request->user(), ['status' => TicketStatus::Resolved->value]);

        return view('teknisi.history', ['tickets' => $tickets]);
    }
}
