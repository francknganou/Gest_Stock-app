<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleController extends Controller
{
    //
    public function __construct()
    {
        // Seul l'admin réel peut accéder à cette page
        $this->middleware(['auth', 'role:admin']);
    }

    public function edit()
    {
        // Les rôles possibles de ton app :
        $roles = ['admin','directeur','comptable','employe'];

        return view('role.edit', [
            'roles' => $roles,
            'current' => session('acting_role', Auth::user()->role),
        ]);
    }

    public function update(Request $request)
    {
        $allowed = ['admin','directeur','comptable','employe'];
        $request->validate([
            'role' => ['required','in:'.implode(',',$allowed)],
        ]);

        // ⚠️ impersonation: on mémorise en session, on NE modifie PAS la base
        session(['acting_role' => $request->role]);

        return redirect()->route('role.edit')
            ->with('success', 'Rôle effectif changé en « '.$request->role.' ».');
    }

    // Optionnel : bouton "revenir à mon rôle"
    public function clear()
    {
        session()->forget('acting_role');
        return back()->with('success','Rôle effectif réinitialisé.');
    }
}
