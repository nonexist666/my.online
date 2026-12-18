<?php

namespace App\Policies;

use App\Models\Catalog;
use App\Models\User;

class CatalogPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->isAdmin();
    }

    public function update(User $user, Catalog $catalog): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Catalog $catalog): bool
    {
        return $user->isAdmin();
    }
}
