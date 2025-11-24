<?php

namespace App\Policies;

use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;
use App\Models\Message;

class MessagePolicy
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
        return $user !== null; 
    }

    public function view(User $user, Message $m): bool 
    {
        return $m->sender_id === $user->id || $m->receiver_id === $user->id;
    }

    public function create(User $user): bool 
    { 
        return $user !== null; 
    }

    public function delete(User $user, Message $m): bool 
    {
        return $m->sender_id === $user->id || $user->isAdmin();
    }
}
