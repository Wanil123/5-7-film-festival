<?php

namespace App\Policies;

use App\Models\Movie;
use App\Models\User;

class MoviePolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('admin');
    }

    public function create(User $user): bool
    {
        return $user->can('admin');
    }

    public function update(User $user, Movie $movie): bool
    {
        return $user->can('admin');
    }

    public function delete(User $user, Movie $movie): bool
    {
        return $user->can('admin');
    }
}
