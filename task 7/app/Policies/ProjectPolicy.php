<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Project;

class ProjectPolicy
{



    public function create(User $user): bool
    {
        return $user->is_admin;
    }


    public function update(User $user, Project $project): bool
    {
        return $user->is_admin;
    }


    public function delete(User $user, Project $project): bool
    {
        return $user->is_admin;
    }
}
