<?php

namespace App\Models;

use App\Enums\InvitationStatus;
use App\Support\InvitationCache;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'template_id',
    'bride_name',
    'bride_nickname',
    'bride_parents',
    'groom_name',
    'groom_nickname',
    'groom_parents',
    'thumbnail',
    'cover_photo',
    'music_url',
])]
class Invitation extends Model
{
    use HasFactory, SoftDeletes;

    protected static function booted(): void
    {
        static::saved(function (self $invitation): void {
            InvitationCache::forget($invitation->slug);
        });

        static::deleted(function (self $invitation): void {
            InvitationCache::forget($invitation->slug);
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
            'status' => InvitationStatus::class,
            'published_at' => 'datetime',
            'expires_at' => 'datetime',
            'manage_token_expires_at' => 'datetime',
            'visitor_count' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Template, $this>
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class)->withTrashed();
    }

    /**
     * @return HasMany<InvitationEvent, $this>
     */
    public function events(): HasMany
    {
        return $this->hasMany(InvitationEvent::class)->orderBy('starts_at');
    }

    /**
     * @return HasMany<InvitationGallery, $this>
     */
    public function galleries(): HasMany
    {
        return $this->hasMany(InvitationGallery::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<LoveStory, $this>
     */
    public function loveStories(): HasMany
    {
        return $this->hasMany(LoveStory::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<DigitalWallet, $this>
     */
    public function digitalWallets(): HasMany
    {
        return $this->hasMany(DigitalWallet::class)->orderBy('sort_order');
    }

    /**
     * @return HasMany<Guest, $this>
     */
    public function guests(): HasMany
    {
        return $this->hasMany(Guest::class);
    }

    /**
     * @return HasMany<Rsvp, $this>
     */
    public function rsvps(): HasMany
    {
        return $this->hasMany(Rsvp::class);
    }

    /**
     * @return HasMany<Wish, $this>
     */
    public function wishes(): HasMany
    {
        return $this->hasMany(Wish::class);
    }

    /**
     * @return HasMany<InvitationVisit, $this>
     */
    public function visits(): HasMany
    {
        return $this->hasMany(InvitationVisit::class);
    }

    /**
     * @param  Builder<Invitation>  $query
     */
    public function scopeActive(Builder $query): void
    {
        $query->where('status', InvitationStatus::Active)
            ->where(fn (Builder $query) => $query->whereNull('expires_at')->orWhere('expires_at', '>', now()));
    }

    /**
     * @param  Builder<Invitation>  $query
     */
    public function scopeExpired(Builder $query): void
    {
        $query->where('status', InvitationStatus::Expired)
            ->orWhere('expires_at', '<=', now());
    }

    public function isExpired(): bool
    {
        return $this->status === InvitationStatus::Expired
            || ($this->expires_at !== null && $this->expires_at->isPast());
    }

    public function isPubliclyVisible(): bool
    {
        return $this->status === InvitationStatus::Active && ! $this->isExpired();
    }

    public function coupleLabel(): string
    {
        return $this->groom_nickname.' & '.$this->bride_nickname;
    }
}
