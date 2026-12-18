<?php

namespace App\Models;

use App\Enums\InvitationEventType;
use App\Support\InvitationCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invitation_id', 'type', 'starts_at', 'ends_at', 'location', 'maps_url'])]
class InvitationEvent extends Model
{
    protected static function booted(): void
    {
        static::saved(function (self $event): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($event->invitation_id)->value('slug'));
        });

        static::deleted(function (self $event): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($event->invitation_id)->value('slug'));
        });
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => InvitationEventType::class,
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Invitation, $this>
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }
}
