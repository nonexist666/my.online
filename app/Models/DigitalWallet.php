<?php

namespace App\Models;

use App\Support\InvitationCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['invitation_id', 'provider', 'account_number', 'account_name', 'sort_order'])]
class DigitalWallet extends Model
{
    protected static function booted(): void
    {
        static::saved(function (self $wallet): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($wallet->invitation_id)->value('slug'));
        });

        static::deleted(function (self $wallet): void {
            InvitationCache::forget(Invitation::withTrashed()->whereKey($wallet->invitation_id)->value('slug'));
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
