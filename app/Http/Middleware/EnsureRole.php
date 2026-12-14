<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * Ensure the authenticated user has one of the allowed roles.
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if ($user === null || ! in_array($user->role?->value, $roles, true)) {
            if (! $request->expectsJson() && ! $request->is('api/*')) {
                abort(403, 'Akses ditolak. Anda tidak memiliki hak untuk tindakan ini.');
            }

            return response()->json([
                'success' => false,
                'message' => 'Akses ditolak. Anda tidak memiliki hak untuk tindakan ini.',
            ], 403);
        }

        return $next($request);
    }
}
