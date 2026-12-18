<?php

namespace App\Models;

use App\Support\InvitationCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invitation_id', 'path', 'caption', 'sort_order'])]
class InvitationGallery extends Model
{
    protected static function booted(): void
    {
        static::saved(function (self $gallery): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($gallery->invitation_id)->value('slug'));
        });

        static::deleted(function (self $gallery): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($gallery->invitation_id)->value('slug'));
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
            'sort_order' => 'integer',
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
