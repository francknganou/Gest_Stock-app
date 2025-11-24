<?php

namespace App\Policies;

use App\Models\Mouvement;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MouvementPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $user): bool
    {
        // admin, comptable, employé peuvent voir (tu peux restreindre plus finement si besoin)
        return in_array($user->role, ['admin','employe','comptable','comptable_secondaire']);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Mouvement  $mouvement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // Voir un mouvement
    public function view(User $user, Mouvement $m): bool 
    { 
        return $this->viewAny($user); 
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // Créer
    public function create(User $user): bool
    {
        // INTERDIT au comptable
        if ($user->role === 'admin') return true;
        if ($user->role === 'employe') return true;
        // comptable & comptable_secondaire : pas de création de mouvements de boutique
        return false;
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Mouvement  $mouvement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // Mettre à jour
    public function update(User $user, Mouvement $m): bool
    {
        if ($user->role === 'admin') return true;
        return false;
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Mouvement  $mouvement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    // Supprimer (facultatif)
    public function delete(User $user, Mouvement $m): bool
    {
        // INTERDIT au comptable
        if ($user->role === 'admin') return true;
        return false;
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Mouvement  $mouvement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Mouvement $mouvement)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Mouvement  $mouvement
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Mouvement $mouvement)
    {
        //
    }

    /** Export (rapport). Admin + Comptable OK, employé optionnel (à toi de voir). */
    public function export(User $user): bool
    {
        return in_array($user->role, ['admin','comptable']);
    }
}
