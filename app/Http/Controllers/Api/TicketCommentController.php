<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreCommentRequest;
use App\Http\Resources\TicketCommentResource;
use App\Models\Ticket;
use App\Services\TicketService;
use Illuminate\Http\JsonResponse;

class TicketCommentController extends Controller
{
    /**
     * Post a comment/message on a ticket.
     */
    public function store(StoreCommentRequest $request, Ticket $ticket, TicketService $service): JsonResponse
    {
        $comment = $service->addComment($ticket, $request->user(), $request->validated('message'));

        return response()->json([
            'success' => true,
            'message' => 'Komentar berhasil dikirim.',
            'data' => new TicketCommentResource($comment),
        ], 201);
    }
}
