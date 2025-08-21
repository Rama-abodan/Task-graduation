<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class UserPolicy
{
    use HandlesAuthorization;

    public function accessDashboard(User $user, User $resource): bool
    {
        return $user->id === $resource->id;
    }


    public function viewProfile(User $user, User $resource): bool
    {
        return $user->id === $resource->id;
    }


    public function updateProfile(User $user, User $resource): bool
    {
        return $user->id === $resource->id;
    }
}
