<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthenticatedSessionController extends Controller
{
    //
    public function store(Request $request)
    {
        $request->validate([
            'email'     => ['required','string','email'],
            'password'  => ['required','string'],
            'role_hint' => ['required','in:admin,employe,comptable'],
        ]);

        // Auth standard
        if (! Auth::attempt($request->only('email','password'), $request->boolean('remember'))) {
            throw ValidationException::withMessages(['email' => __('auth.failed')]);
        }

        $request->session()->regenerate();

        // Vérifie la concordance avec le rôle choisi
        $user = Auth::user();
        if (!in_array($user->role, ['admin','employe','comptable'], true) || $user->role !== $request->role_hint) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            throw ValidationException::withMessages([
                'role_hint' => 'Le type de compte choisi ne correspond pas à votre profil.',
            ]);
        }

        return redirect()->intended(route('dashboard'));
    }
}
