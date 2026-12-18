<?php

namespace App\Enums;

enum QuotaEntryType: string
{
    case TopUp = 'topup';
    case Deduct = 'deduct';
    case Adjust = 'adjust';

    public function label(): string
    {
        return match ($this) {
            self::TopUp => 'Penambahan',
            self::Deduct => 'Pemakaian',
            self::Adjust => 'Koreksi',
        };
    }
}
