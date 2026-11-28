<?php

namespace App\Policies;

use App\Models\Rendement;
use App\Models\User;

class RendementPolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Rendement $rendement): bool
    {
        return $user->estRespo() || $rendement->user_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->estRespo();
    }

    public function update(User $user, Rendement $rendement): bool
    {
        return $user->estRespo();
    }

    public function delete(User $user, Rendement $rendement): bool
    {
        return $user->estRespo();
    }
}
