<?php

namespace App\Policies;

use App\Models\Respo;
use App\Models\User;

class RespoPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->estRespo();
    }

    public function view(User $user, Respo $respo): bool
    {
        return $user->estRespo();
    }

    public function create(User $user): bool
    {
        return false;
    }

    public function update(User $user, Respo $respo): bool
    {
        return false;
    }

    public function delete(User $user, Respo $respo): bool
    {
        return false;
    }
}
