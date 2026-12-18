<?php

namespace App\Support;

final class PhoneNumber
{
    /**
     * Normalize an Indonesian phone number to the 62-prefixed international format.
     */
    public static function normalize(?string $value): ?string
    {
        if ($value === null) {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $value) ?? '';

        if ($digits === '') {
            return null;
        }

        if (str_starts_with($digits, '0')) {
            $digits = '62'.substr($digits, 1);
        } elseif (str_starts_with($digits, '8')) {
            $digits = '62'.$digits;
        }

        return $digits;
    }

    public static function isValid(?string $value): bool
    {
        return $value !== null && preg_match('/^62[0-9]{8,13}$/', $value) === 1;
    }
}
