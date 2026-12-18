<?php

namespace App\Enums;

enum WishStatus: string
{
    case Pending = 'pending';
    case Visible = 'visible';
    case Hidden = 'hidden';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Menunggu',
            self::Visible => 'Tampil',
            self::Hidden => 'Disembunyikan',
        };
    }
}
