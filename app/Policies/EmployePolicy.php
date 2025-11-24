<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Employe;

class EmployePolicy
{
    use HandlesAuthorization;

    /**
     * Create a new policy instance.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    public function viewAny(User $user): bool 
    { 
        return $user->role === 'admin'; 
    }
    public function view(User $user, Employe $employe): bool 
    { 
        return $user->role === 'admin'; 
    }
    public function create(User $user): bool 
    { 
        return $user->role === 'admin'; 
    }
    public function update(User $user, Employe $employe): bool 
    { 
        return $user->role === 'admin'; 
    }
    public function delete(User $user, Employe $employe): bool 
    { 
        return $user->role === 'admin'; 
    }
}
