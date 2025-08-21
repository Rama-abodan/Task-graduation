<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Service;

class ServicePolicy
{
    
    public function create(User $user): bool
    {
        return $user->is_admin; 
    }
    
    public function update(User $user, Service $service): bool
    {
        return  $user->is_admin; 
    }
    
    public function delete(User $user, Service $service): bool
    {
        return  $user->is_admin; 
    }
}
