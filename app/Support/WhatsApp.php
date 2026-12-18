<?php

namespace App\Support;

final class WhatsApp
{
    /**
     * Build a wa.me link for the given international phone number.
     */
    public static function link(?string $phone, string $message): ?string
    {
        if ($phone === null || $phone === '') {
            return null;
        }

        return 'https://wa.me/'.PhoneNumber::normalize($phone).'?text='.rawurlencode($message);
    }
}
