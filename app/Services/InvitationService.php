<?php

namespace App\Services;

use App\Enums\InvitationStatus;
use App\Models\Invitation;
use App\Models\User;
use App\Support\SlugGenerator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class InvitationService
{
    public function __construct(
        private readonly QuotaService $quotaService,
        private readonly ImageService $imageService,
    ) {}

    /**
     * Create an invitation for a customer and deduct one quota inside a transaction.
     *
     * @param  array{groom_name: string, groom_nickname: string, groom_parents: string, bride_name: string, bride_nickname: string, bride_parents: string, template_id: int|string}  $data
     */
    public function createForCustomer(User $customer, array $data, User $actor): Invitation
    {
        return DB::transaction(function () use ($customer, $data, $actor): Invitation {
            $invitation = $this->createRecord($customer, $data);

            $this->quotaService->deduct(
                $customer,
                1,
                $actor,
                "Membuat undangan #{$invitation->id} ({$invitation->slug}).",
            );

            return $invitation;
        });
    }

    /**
     * Create an invitation on behalf of a customer without deducting quota.
     * Generates the no-login guest management token.
     *
     * @param  array{groom_name: string, groom_nickname: string, groom_parents: string, bride_name: string, bride_nickname: string, bride_parents: string, template_id: int|string}  $data
     */
    public function createByAdmin(User $customer, array $data): Invitation
    {
        return DB::transaction(function () use ($customer, $data): Invitation {
            $invitation = $this->createRecord($customer, $data);

            $invitation->forceFill([
                'manage_token' => Str::random(48),
                'manage_token_expires_at' => $invitation->expires_at,
            ])->save();

            return $invitation;
        });
    }

    public function publish(Invitation $invitation): void
    {
        $invitation->forceFill([
            'status' => InvitationStatus::Active,
            'published_at' => now(),
        ])->save();

        $this->refreshOgImage($invitation);
    }

    /**
     * Regenerate the 1200x630 OG image from the invitation thumbnail when possible.
     */
    public function refreshOgImage(Invitation $invitation): void
    {
        if ($invitation->thumbnail === null) {
            return;
        }

        $destination = "og/{$invitation->slug}.jpg";
        $path = $this->imageService->generateOg($invitation->thumbnail, $destination);

        if ($path !== null) {
            $invitation->forceFill(['og_image' => $path])->save();
        }
    }

    /**
     * @param  array{groom_name: string, groom_nickname: string, groom_parents: string, bride_name: string, bride_nickname: string, bride_parents: string, template_id: int|string}  $data
     */
    private function createRecord(User $customer, array $data): Invitation
    {
        $slug = SlugGenerator::unique(
            "{$data['groom_nickname']}-{$data['bride_nickname']}",
            'invitations',
        );

        $invitation = new Invitation([
            'template_id' => (int) $data['template_id'],
            'groom_name' => $data['groom_name'],
            'groom_nickname' => $data['groom_nickname'],
            'groom_parents' => $data['groom_parents'],
            'bride_name' => $data['bride_name'],
            'bride_nickname' => $data['bride_nickname'],
            'bride_parents' => $data['bride_parents'],
        ]);

        $invitation->forceFill([
            'user_id' => $customer->id,
            'slug' => $slug,
            'status' => InvitationStatus::Draft,
            'expires_at' => now()->addMonths(4),
        ])->save();

        return $invitation->refresh();
    }
}
