<?php

namespace App\Policies;

use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('admin');
    }

    public function create(User $user): bool
    {
        return $user->can('admin');
    }

    public function update(User $user, User $cible): bool
    {
        return $user->can('admin');
    }

    public function delete(User $user, User $cible): bool
    {
        return $user->can('admin') && $user->id !== $cible->id;
    }
}
