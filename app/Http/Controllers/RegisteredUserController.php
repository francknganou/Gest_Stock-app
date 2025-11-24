<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;

class RegisteredUserController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'role'     => ['required','in:admin,employe,comptable'],
            'name'     => ['required','string','max:255'],
            'phone'    => 'nullable|string|max:30',
            'email'    => ['required','string','email','max:255','unique:users'],
            'password' => ['required','confirmed', Rules\Password::defaults()],
        ]);

        $role = 'admin';
        // Bloque l’auto-inscription pour employé/comptable
        if (in_array($request->role, ['employe','comptable'], true)) {
            return back()->withInput()->with('info', 'Veillez contacter votre administrateur pour pouvoir avoir un compte !');
        }

        // Autoriser uniquement la création d’Admin ici (les autres rôles sont créés par l’admin via EmployeController)
        $user = User::create([
            'name'                 => $request->name,
            'email'                => $request->email,
            'phone'                => $request->phone,
            'password'             => Hash::make($request->password),
            'role'                 => $role,
            'must_change_password' => false,
        ]);

        event(new Registered($user));
        auth()->login($user);

        return redirect()->route('boutiques.create')->with(
            'info',
            'Créez votre boutique principale pour accéder à votre tableau de bord.'
        );
    }
}
