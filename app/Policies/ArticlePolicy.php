<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ArticlePolicy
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

    public function viewAny(User $u)
    {
        return in_array($u->role,['admin','comptable']); 
    }

    public function view(User $u, Article $a)
    {
        return $this->viewAny($u); 
    }

    public function create(User $u)
    {
        return $u->role === 'admin'; 
    }
    public function update(User $u, Article $a)
    {
        return $u->role === 'admin'; 
    }

    public function delete(User $u, Article $a)
    {
        return $u->role === 'admin'; 
    }


}
