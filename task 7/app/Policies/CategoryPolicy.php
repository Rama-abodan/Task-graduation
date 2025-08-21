<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Category;

class CategoryPolicy
{


    public function create(User $user): bool
    {
        return $user->is_admin; 
    }


    public function update(User $user, Category $category): bool
    {
        return $user->is_admin; 
    }


    public function delete(User $user, Category $category): bool
    {
        return $user->is_admin; 
    }

    
    public function forceDelete(User $user, Category $category): bool
    {
        return $user->is_admin;
    }
}
