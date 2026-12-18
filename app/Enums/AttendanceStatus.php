<?php

namespace App\Enums;

enum AttendanceStatus: string
{
    case Attending = 'attending';
    case NotAttending = 'not_attending';
    case Maybe = 'maybe';

    public function label(): string
    {
        return match ($this) {
            self::Attending => 'Hadir',
            self::NotAttending => 'Tidak Hadir',
            self::Maybe => 'Ragu',
        };
    }
}
