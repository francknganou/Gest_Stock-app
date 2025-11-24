<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ProfileController extends Controller
{
    //
    public function show()
    {
        $user = Auth::user();

        return view('profil.show', compact('user'));
    }

    public function preferences()
    {
        $user = Auth::user();

        return view('profil.preferences', compact('user'));
    }

    public function updatePreferences(\Illuminate\Http\Request $request)
    {
        $data = $request->validate([
            'langue' => ['required','in:fr,en'],
            'theme'  => ['required','in:light,dark'],
        ]);

        $user = auth()->user();
        $user->update([
            'locale' => $data['langue'],
            'theme'  => $data['theme'],
        ]);

        // Effet instantané dans la session courante
        session(['locale' => $data['langue'], 'theme' => $data['theme']]);

        return back()->with('success', 'Préférences mises à jour avec succès ✅');
    }

    public function updateAvatar(Request $request)
    {
        $request->validate([
            'avatar' => ['required','image','max:2048'], 
        ]);

        $user = $request->user();

        // supprimer l’ancien si local
        if ($user->avatar_path && Storage::disk('public')->exists($user->avatar_path)) {
            Storage::disk('public')->delete($user->avatar_path);
        }

        $path = $request->file('avatar')->store('avatars', 'public');
        $user->avatar_path = $path;
        $user->save();

        return back()->with('success', 'Photo de profil mise à jour.');
    }
}
