<?php

namespace App\Http\Controllers\Web;

use App\Enums\TicketStatus;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreTicketRequest;
use App\Services\TicketService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PelaporController extends Controller
{
    /**
     * Show the new complaint form.
     */
    public function create(): View
    {
        return view('pelapor.create');
    }

    /**
     * Store a new ticket and return to the active list.
     */
    public function store(StoreTicketRequest $request, TicketService $service): RedirectResponse
    {
        $service->create(
            $request->user(),
            $request->safe()->except('attachment'),
            $request->file('attachment'),
        );

        return redirect()
            ->route('pelapor.active')
            ->with('status_title', 'Tiket berhasil dibuat')
            ->with('status', 'Tiket berhasil dibuat. SLA telah dihitung otomatis.');
    }

    /**
     * Tickets that are still OPEN or IN_PROGRESS.
     */
    public function active(Request $request, TicketService $service): View
    {
        $tickets = $service->listFor($request->user())
            ->reject(fn ($ticket): bool => $ticket->status === TicketStatus::Resolved)
            ->values();

        return view('pelapor.active', ['tickets' => $tickets]);
    }

    /**
     * Archived tickets that are already RESOLVED.
     */
    public function history(Request $request, TicketService $service): View
    {
        $tickets = $service->listFor($request->user(), ['status' => TicketStatus::Resolved->value]);

        return view('pelapor.history', ['tickets' => $tickets]);
    }
}
