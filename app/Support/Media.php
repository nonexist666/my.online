<?php

namespace App\Support;

use Illuminate\Support\Facades\Storage;

final class Media
{
    public static function url(?string $base, int $width = 800): ?string
    {
        if ($base === null || $base === '') {
            return null;
        }

        return Storage::disk('public')->url("{$base}-{$width}.webp");
    }

    public static function blurUrl(?string $base): ?string
    {
        if ($base === null || $base === '') {
            return null;
        }

        return Storage::disk('public')->url("{$base}-blur.webp");
    }

    public static function srcset(?string $base): string
    {
        if ($base === null || $base === '') {
            return '';
        }

        return collect([400, 800, 1600])
            ->map(fn (int $width): string => Storage::disk('public')->url("{$base}-{$width}.webp")." {$width}w")
            ->implode(', ');
    }
}
