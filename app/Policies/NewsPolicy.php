<?php

namespace App\Policies;

use App\Models\News;
use App\Models\User;

class NewsPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can('admin');
    }

    public function create(User $user): bool
    {
        return $user->can('admin');
    }

    public function update(User $user, News $news): bool
    {
        return $user->can('admin');
    }

    public function delete(User $user, News $news): bool
    {
        return $user->can('admin');
    }
}
