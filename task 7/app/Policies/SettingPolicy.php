<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Settings;


class SettingPolicy
{
    public function create(User $user): bool
    {
        return $user->is_admin;
    }


    public function delete(User $user, Settings $settings): bool
    {
        return $user->is_admin;
    }
}
