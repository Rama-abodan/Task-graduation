<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Section;

class SectionPolicy
{

    public function create(User $user): bool
    {
        return $user->is_admin;
    }


    public function update(User $user, Section $section): bool
    {
        return  $user->is_admin;
    }


    public function delete(User $user, Section $section): bool
    {
        return $user->is_admin;
    }
}
