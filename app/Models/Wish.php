<?php

namespace App\Models;

use App\Enums\WishStatus;
use App\Support\InvitationCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invitation_id', 'guest_id', 'name', 'message', 'ip'])]
class Wish extends Model
{
    use HasFactory;

    protected static function booted(): void
    {
        static::saved(function (self $wish): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($wish->invitation_id)->value('slug'));
        });

        static::deleted(function (self $wish): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($wish->invitation_id)->value('slug'));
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
            'status' => WishStatus::class,
        ];
    }

    public function isGeneral(): bool
    {
        return $this->guest_id === null;
    }

    public function originLabel(): string
    {
        return $this->isGeneral() ? 'Tamu Umum' : 'Tamu Undangan';
    }

    /**
     * @return BelongsTo<Invitation, $this>
     */
    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /**
     * @return BelongsTo<Guest, $this>
     */
    public function guest(): BelongsTo
    {
        return $this->belongsTo(Guest::class);
    }

    /**
     * @param  Builder<Wish>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('status', WishStatus::Visible);
    }
}
