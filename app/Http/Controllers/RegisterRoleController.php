<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterRoleController extends Controller
{
    //
    public function show()
    {
        return view('auth.register_role');
    }

    public function store(Request $request)
    {
        $role = $request->input('role');

        // Employé/Comptable : on n’autorise pas l’auto-inscription
        if (in_array($role, ['employe','comptable'], true)) {
            return back()->withErrors([
                'role' => 'Contactez votre administrateur afin de pourvoir avoir un compte !'
            ])->withInput();
        }

        // Admin : on contrôle
        if ($role !== 'admin') {
            return back()->withErrors(['role' => 'Rôle invalide.'])->withInput();
        }

        $hasAdmin = User::where('role','admin')->exists();
        $codeOk   = !$hasAdmin || $request->input('admin_code') === config('app.admin_reg_code');

        if (! $codeOk) {
            return back()->withErrors(['admin_code' => 'Code administrateur invalide.'])->withInput();
        }

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:8|confirmed',
            'role'       => 'required|in:admin,employe,comptable',
            'admin_code' => 'nullable|string',
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
            'role'     => 'admin',
            // Optionnel: paramètres à compléter plus tard
            'pending_params' => null,
        ]);

        auth()->login($user);
        return redirect()->route('dashboard')->with('success','Compte administrateur créé.');
    }
}
