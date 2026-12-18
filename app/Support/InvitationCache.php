<?php

namespace App\Support;

use App\Models\Invitation;
use Closure;
use Illuminate\Support\Facades\Cache;

class InvitationCache
{
    private const TTL_MINUTES = 60;

    public static function key(string $slug): string
    {
        return "invitation:public:{$slug}";
    }

    /**
     * @template T
     *
     * @param  Closure(): T  $callback
     * @return T
     */
    public static function remember(string $slug, Closure $callback): mixed
    {
        return Cache::remember(self::key($slug), now()->addMinutes(self::TTL_MINUTES), $callback);
    }

    public static function forget(?string $slug): void
    {
        if ($slug === null || $slug === '') {
            return;
        }

        Cache::forget(self::key($slug));
    }

    public static function forgetForTemplate(int $templateId): void
    {
        $slugs = Invitation::withTrashed()
            ->where('template_id', $templateId)
            ->pluck('slug');

        foreach ($slugs as $slug) {
            self::forget($slug);
        }
    }
}
