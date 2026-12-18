<?php

namespace App\Console\Commands;

use App\Concerns\LogsActivity;
use App\Enums\InvitationStatus;
use App\Models\Invitation;
use Illuminate\Console\Command;

class ExpireInvitations extends Command
{
    use LogsActivity;

    protected $signature = 'invitations:expire';

    protected $description = 'Tandai undangan yang sudah melewati masa tayang sebagai kedaluwarsa';

    public function handle(): int
    {
        $count = 0;

        Invitation::query()
            ->where('status', InvitationStatus::Active)
            ->whereNotNull('expires_at')
            ->where('expires_at', '<=', now())
            ->chunkById(100, function ($invitations) use (&$count): void {
                foreach ($invitations as $invitation) {
                    $invitation->forceFill(['status' => InvitationStatus::Expired])->save();
                    $this->logActivity('invitation.expired', $invitation, "Undangan {$invitation->slug} kedaluwarsa.");
                    $count++;
                }
            });

        $this->info("{$count} undangan ditandai kedaluwarsa.");

        return self::SUCCESS;
    }
}
