<?php

namespace App\Enums;

enum InvitationStatus: string
{
    case Draft = 'draft';
    case Active = 'active';
    case Expired = 'expired';

    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draf',
            self::Active => 'Tayang',
            self::Expired => 'Kedaluwarsa',
        };
    }

    public function isPubliclyVisible(): bool
    {
        return $this === self::Active;
    }
}
