<?php

namespace App\Enums;

enum InvitationEventType: string
{
    case Akad = 'akad';
    case Resepsi = 'resepsi';

    public function label(): string
    {
        return match ($this) {
            self::Akad => 'Akad Nikah',
            self::Resepsi => 'Resepsi',
        };
    }
}
