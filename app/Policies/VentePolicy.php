<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vente;
use Illuminate\Auth\Access\HandlesAuthorization;

class VentePolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function viewAny(User $u): bool 
    {
        return in_array($u->role, ['admin','employe','comptable']);
    }

    /**
     * Determine whether the user can view the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vente  $vente
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function view(User $u, Vente $v): bool
    {
        if ($u->role === 'admin') return true;
        if ($u->role === 'comptable') return true; // comptable peut VOIR partout
        // employé : voit ses ventes de sa boutique
        return $u->role==='employe' 
            && ($v->user_id === $u->id || optional($u->employe)->boutique_id === $v->boutique_id);
    }

    /**
     * Determine whether the user can create models.
     *
     * @param  \App\Models\User  $user
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function create(User $u): bool 
    {
        return in_array($u->role, ['admin','employe']); // comptable NE PEUT PAS créer
    }

    /**
     * Determine whether the user can update the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vente  $vente
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function update(User $u, Vente $v): bool 
    {
        // facultatif : souvent on verrouille la modif
        return $u->role==='admin'; // employé/comptable ne modifient pas
    }

    /**
     * Determine whether the user can delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vente  $vente
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function delete(User $u, Vente $v): bool 
    {
        return $u->role==='admin';
    }

    /**
     * Determine whether the user can restore the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vente  $vente
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function restore(User $user, Vente $vente)
    {
        //
    }

    /**
     * Determine whether the user can permanently delete the model.
     *
     * @param  \App\Models\User  $user
     * @param  \App\Models\Vente  $vente
     * @return \Illuminate\Auth\Access\Response|bool
     */
    public function forceDelete(User $user, Vente $vente)
    {
        //
    }

    public function export(User $u): bool 
    {
        return in_array($u->role, ['admin','employe']); // comptable ne télécharge pas
    }
}
