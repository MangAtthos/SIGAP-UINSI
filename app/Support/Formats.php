<?php

namespace App\Support;

use Carbon\CarbonInterface;
use Illuminate\Support\Carbon;

final class Formats
{
    /**
     * Format a timestamp the same way the former client-side UI did (id-ID, medium/short).
     */
    public static function dateTime(?CarbonInterface $value): string
    {
        if ($value === null) {
            return '-';
        }

        return Carbon::instance($value)
            ->setTimezone('Asia/Makassar')
            ->locale('id')
            ->translatedFormat('j M Y, H.i');
    }

    /**
     * Build up to two uppercase initials from a display name.
     */
    public static function initials(?string $name): string
    {
        $name = trim((string) $name);

        if ($name === '') {
            return '?';
        }

        $parts = array_slice(array_filter(preg_split('/\s+/', $name) ?: []), 0, 2);

        $initials = implode('', array_map(
            static fn (string $part): string => mb_strtoupper(mb_substr($part, 0, 1)),
            $parts,
        ));

        return $initials !== '' ? $initials : '?';
    }

    /**
     * Human-readable label for a ticket status value.
     */
    public static function statusLabel(?string $status): string
    {
        return [
            'OPEN' => 'Open',
            'IN_PROGRESS' => 'In Progress',
            'RESOLVED' => 'Resolved',
        ][$status] ?? (string) $status;
    }
}
