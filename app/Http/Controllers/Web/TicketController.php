<?php

namespace App\Http\Controllers\Web;

use App\Enums\TicketStatus;
use App\Enums\UserRole;
use App\Exceptions\TicketVersionConflictException;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Requests\UpdateTicketStatusRequest;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\View\View;

class TicketController extends Controller
{
    /**
     * Show a ticket. JSON requests receive the modal fragment.
     */
    public function show(Request $request, Ticket $ticket): View|JsonResponse
    {
        abort_unless($ticket->isVisibleTo($request->user()), 403, 'Anda tidak berhak mengakses tiket ini.');

        $ticket->load(['reporter', 'technician', 'logs.actor', 'comments.user']);

        if ($request->expectsJson()) {
            return response()->json($this->modalPayload($ticket));
        }

        return view('tickets.show', ['ticket' => $ticket]);
    }

    /**
     * Append a comment to the ticket conversation.
     */
    public function comment(StoreCommentRequest $request, Ticket $ticket, TicketService $service): JsonResponse|RedirectResponse
    {
        $service->addComment($ticket, $request->user(), $request->validated('message'));

        $ticket->load(['reporter', 'technician', 'logs.actor', 'comments.user']);

        if ($request->expectsJson()) {
            return response()->json($this->modalPayload($ticket, 'Komentar berhasil dikirim.', 'Komentar terkirim'));
        }

        return redirect()
            ->back()
            ->with('status_title', 'Komentar terkirim')
            ->with('status', 'Komentar berhasil dikirim.')
            ->with('open_ticket', $ticket->id);
    }

    /**
     * Change ticket status or assign a technician.
     */
    public function updateStatus(
        UpdateTicketStatusRequest $request,
        Ticket $ticket,
        TicketService $service,
    ): JsonResponse|RedirectResponse {
        try {
            $ticket = $service->updateStatus($ticket, $request->user(), $request->validated());
        } catch (TicketVersionConflictException $exception) {
            if ($request->expectsJson()) {
                return $exception->render($request);
            }

            return redirect()
                ->back()
                ->with('error_title', 'Gagal memperbarui tiket')
                ->with('error', $exception->getMessage())
                ->with('open_ticket', $ticket->id)
                ->withErrors(['version' => 'Versi tiket tidak lagi sesuai (stale version).']);
        }

        $ticket->load(['reporter', 'technician', 'logs.actor', 'comments.user']);

        $newStatus = $request->validated('new_status');
        $assigned = $request->user()->isAdmin() && $request->filled('technician_id');

        [$noticeTitle, $message] = match (true) {
            $assigned => ['Teknisi ditugaskan', 'Tiket berhasil di-assign ke teknisi.'],
            $newStatus === TicketStatus::Resolved->value => ['Tiket selesai', 'Tiket #'.$ticket->id.' berhasil diselesaikan.'],
            $newStatus === TicketStatus::InProgress->value => ['Tiket mulai dikerjakan', 'Tiket #'.$ticket->id.' mulai dikerjakan.'],
            default => ['Status diperbarui', 'Status tiket berhasil diperbarui.'],
        };

        if ($request->expectsJson()) {
            return response()->json($this->modalPayload($ticket, $message, $noticeTitle));
        }

        return redirect()
            ->back()
            ->with('status_title', $noticeTitle)
            ->with('status', $message)
            ->with('open_ticket', $ticket->id);
    }

    /**
     * @return array{title: string, html: string, message?: string, notice?: array{type: string, title: string, message: string}}
     */
    private function modalPayload(Ticket $ticket, ?string $message = null, ?string $noticeTitle = null): array
    {
        $payload = [
            'title' => '#'.$ticket->id.' — '.$ticket->title,
            'html' => view('partials.ticket-detail', [
                'ticket' => $ticket,
                'technicians' => $this->assignableTechnicians(),
            ])->render(),
        ];

        if ($message !== null) {
            $payload['message'] = $message;
            $payload['notice'] = [
                'type' => 'success',
                'title' => $noticeTitle ?? 'Berhasil',
                'message' => $message,
            ];
        }

        return $payload;
    }

    /**
     * Technician options for the admin assign control inside the modal.
     */
    private function assignableTechnicians(): Collection
    {
        if (! auth()->user()?->isAdmin()) {
            return collect();
        }

        return User::query()
            ->where('role', UserRole::Teknisi->value)
            ->orderBy('name')
            ->get();
    }
}
