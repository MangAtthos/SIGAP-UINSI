<?php

namespace App\Enums;

enum TicketPriority: string
{
    case Low = 'LOW';
    case Medium = 'MEDIUM';
    case High = 'HIGH';
    case Urgent = 'URGENT';

    /**
     * SLA window (in hours) for each priority.
     */
    public function slaHours(): int
    {
        return match ($this) {
            self::Urgent => 4,
            self::High => 12,
            self::Medium => 24,
            self::Low => 48,
        };
    }
}
