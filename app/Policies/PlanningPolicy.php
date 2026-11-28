<?php

namespace App\Policies;

use App\Models\Planning;
use App\Models\User;

class PlanningPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Un brouillon n'est visible que du responsable
    public function view(User $user, Planning $planning): bool
    {
        return $user->respo !== null || $planning->publie_le !== null;
    }

    public function create(User $user): bool
    {
        return $user->respo !== null;
    }

    public function update(User $user, Planning $planning): bool
    {
        return $user->respo !== null;
    }

    public function delete(User $user, Planning $planning): bool
    {
        return $user->respo !== null;
    }
}
