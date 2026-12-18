<?php

namespace App\Policies;

use App\Models\Guest;
use App\Models\Invitation;
use App\Models\User;

class GuestPolicy
{
    public function viewAny(User $user, Invitation $invitation): bool
    {
        return $this->canManage($user, $invitation);
    }

    public function create(User $user, Invitation $invitation): bool
    {
        return $this->canManage($user, $invitation);
    }

    public function update(User $user, Guest $guest): bool
    {
        return $this->canManage($user, $guest->invitation);
    }

    public function delete(User $user, Guest $guest): bool
    {
        return $this->canManage($user, $guest->invitation);
    }

    private function canManage(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin() || $invitation->user_id === $user->id;
    }
}
