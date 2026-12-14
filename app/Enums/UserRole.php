<?php

namespace App\Enums;

enum UserRole: string
{
    case Admin = 'ADMIN';
    case Teknisi = 'TEKNISI';
    case Pelapor = 'PELAPOR';
}
