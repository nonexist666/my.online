<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

#[Fillable(['key', 'value'])]
class Setting extends Model
{
    public const ADMIN_WHATSAPP = 'admin_whatsapp';

    public static function get(string $key, ?string $default = null): ?string
    {
        $settings = Cache::rememberForever('settings.all', fn (): array => static::query()->pluck('value', 'key')->all());

        return $settings[$key] ?? $default;
    }

    public static function put(string $key, ?string $value): void
    {
        static::query()->updateOrCreate(['key' => $key], ['value' => $value]);

        Cache::forget('settings.all');
    }

    public static function adminWhatsapp(): ?string
    {
        return static::get(self::ADMIN_WHATSAPP);
    }
}
