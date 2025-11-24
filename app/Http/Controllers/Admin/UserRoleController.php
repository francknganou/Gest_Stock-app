<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\User;

class UserRoleController extends Controller
{
    //
    public function update(Request $request, User $user)
    {
        $this->authorize('manageUsers'); // Gate/Policy pour l’admin
        $data = $request->validate([
            'role' => 'required|in:admin,employe,comptable',
        ]);
        $user->update(['role' => $data['role']]);
        return back()->with('success', "Rôle mis à jour en « {$data['role']} ».");
    }
}