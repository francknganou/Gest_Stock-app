<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PasswordForceController extends Controller
{
    //
    public function showForm(Request $request)
    {
        $email = $request->query('email');
        $token = $request->query('token');

        return view('auth.passwords.force-change');         
    }

    public function update(Request $request)
    {
        $request->validate([
            'password'              => 'required|confirmed|min:8',
        ]);
        $data = $request->only('password');

        $user = $request->user();
        if ($user->password_expires_at && now()->greaterThan($user->password_expires_at)) {
            return back()->withErrors(['password' => 'Votre mot de passe temporaire a expiré. Demandez un nouveau lien de réinitialisation.']);
        }

        $user = $request->user();
        $user->forceFill([
            'password'              => Hash::make($data['password']),
            'must_change_password'  => false,
            'password_changed_at'   => now(),
            'password_expires_at'   => null,
            'password_change_token' => null,
        ])->save();

        // Déconnecte d’autres sessions si besoin
        try { Auth::logoutOtherDevices($request->input('password')); } catch (\Throwable $e) {}

        return redirect()->route('login')->with('status', 'Mot de passe changé. Vous pouvez vous connecter.');
    }
}
