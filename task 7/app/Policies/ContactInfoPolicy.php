<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Contact_info;

class ContactInfoPolicy
{

    public function viewAny(User $user): bool
    {
        return $user->is_admin;
    }


    public function view(User $user, Contact_info $contactInfo): bool
    {
        return $user->id === $contactInfo->user_id || $user->is_admin;
    }


    public function create(User $user): bool
    {
        return true;
    }


    public function update(User $user, Contact_info $contactInfo): bool
    {
        return $user->id === $contactInfo->user_id;
    }


    public function delete(User $user, Contact_info $contactInfo): bool
    {
        return $user->id === $contactInfo->user_id || $user->is_admin;
    }
}
