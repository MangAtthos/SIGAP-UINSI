<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TicketVersionConflictException extends Exception
{
    public function __construct(private readonly ?int $currentVersion = null)
    {
        parent::__construct('Ticket version conflict.');
    }

    /**
     * Render the lost-update conflict as HTTP 409.
     */
    public function render(Request $request): JsonResponse
    {
        return response()->json([
            'success' => false,
            'message' => 'Tiket sudah diubah oleh pengguna lain. Muat ulang data tiket terbaru sebelum mencoba lagi.',
            'errors' => [
                'version' => ['Versi tiket tidak lagi sesuai (stale version).'],
            ],
            'data' => [
                'current_version' => $this->currentVersion,
            ],
        ], 409);
    }
}
