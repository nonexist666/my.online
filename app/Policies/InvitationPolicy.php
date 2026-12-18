<?php

namespace App\Policies;

use App\Models\Invitation;
use App\Models\User;

class InvitationPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin() || $this->owns($user, $invitation);
    }

    public function create(User $user): bool
    {
        return $user->isAdmin() || $user->is_active;
    }

    public function update(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin() || $this->owns($user, $invitation);
    }

    public function delete(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin();
    }

    public function extend(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin();
    }

    public function manageGuests(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin() || $this->owns($user, $invitation);
    }

    public function viewRecap(User $user, Invitation $invitation): bool
    {
        return $user->isAdmin() || $this->owns($user, $invitation);
    }

    private function owns(User $user, Invitation $invitation): bool
    {
        return $invitation->user_id === $user->id;
    }
}
