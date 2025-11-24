<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Carbon\Carbon;

use App\Models\User;
use App\Models\Employe;
use App\Models\Boutique;
use App\Mail\UserTempPasswordMail;

class EmployeController extends Controller
{
    /** Liste : on reste compatible avec la vue existante en gardant la table employes comme source */
    public function index()
    {
        // On charge la boutique liée et on affiche TOUTES les fiches (employé, comptable, comptable secondaire)
        $employes = Employe::with('boutique', 'user')
            ->orderBy('nom')
            ->paginate(15);

        return view('employes.index', compact('employes'));
    }

    public function create()
    {
        $this->authorize('create', Employe::class);

        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);

        // ➜ on expose bien les 3 rôles
        $roles = [
            'employe'               => 'Employé',
            'comptable'             => 'Comptable',
            'comptable_secondaire'  => 'Comptable secondaire',
        ];

        return view('employes.create', compact('boutiques', 'roles'));
    }

    public function store(Request $request)
    {
        $this->authorize('create', Employe::class);

        $data = $request->validate([
            'role'        => 'required|in:employe,comptable,comptable_secondaire,admin',
            'name'        => 'required|string|max:255',
            'email'       => 'required|email|max:255|unique:users,email',
            'phone'       => 'nullable|string|max:50',
            'boutique_id' => 'nullable|exists:boutiques,id',
        ]);

        // Règles d’affectation boutique
        if ($data['role'] === 'comptable') {
            $data['boutique_id'] = null; // comptable principal: pas d’affectation unique
        }
        if ($data['role'] === 'comptable_secondaire' && empty($data['boutique_id'])) {
            return back()->withErrors(['boutique_id' => 'La boutique est obligatoire pour un comptable secondaire.'])->withInput();
        }

        // 1) Crée l'utilisateur (users)
        $tempPassword = \Illuminate\Support\Str::random(10);
        $user = \App\Models\User::create([
            'name'                  => $data['name'],
            'email'                 => $data['email'],
            'phone'                 => $data['phone'] ?? null,
            'role'                  => $data['role'],
            'password'              => \Illuminate\Support\Facades\Hash::make($tempPassword),
            'must_change_password'  => true,
            'password_expires_at'   => \Carbon\Carbon::now()->addMinutes(10),
            'password_changed_at'   => null,
            'password_change_token' => \Illuminate\Support\Str::random(40),
        ]);

        // 2) Crée/associe systématiquement la fiche employé (employes)
        \App\Models\Employe::updateOrCreate(
            ['user_id' => $user->id],
            [
                'nom'         => $data['name'],
                'email'       => $data['email'] ?? null,
                'boutique_id' => $data['boutique_id'] ?? null,
            ]
        );

        // 3) Envoie du mail (optionnel, inchangé)
        try {
            \Mail::to($user->email)->send(new \App\Mail\UserTempPasswordMail($user, $tempPassword));
        } catch (\Throwable $e) {
            \Log::error('Mail envoi échec: '.$e->getMessage());
            return redirect()->route('employes.index')
                ->with('warning', "Utilisateur créé (MDP: {$tempPassword}) mais e-mail non envoyé.");
        }

        return redirect()->route('employes.index')
            ->with('success', "Utilisateur {$user->name} ({$user->role}) créé et visible dans la liste des employés.");
    }

    public function edit(Employe $employe)
    {
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        return view('employes.edit', compact('employe','boutiques'));
    }

    public function update(Request $request, Employe $employe)
    {
        $data = $request->validate([
            'nom'         => ['required','string','max:255'],
            'boutique_id' => ['nullable','exists:boutiques,id'],
            'email'       => [
                'required','email','max:255',
                Rule::unique('users','email')->ignore($employe->user_id),
                Rule::unique('employes','email')->ignore($employe->id),
            ],
            'telephone'   => ['nullable','string','max:50'],
        ]);

        $employe->update($data);

        // Synchroniser le User lié (nom / email / boutique)
        if ($employe->user) {
            $employe->user->update([
                'name'        => $data['nom'],
                'email'       => $data['email'],
                'boutique_id' => $data['boutique_id'] ?? null,
                'phone'       => $data['telephone'] ?? $employe->user->phone,
            ]);
        }

        return redirect()->route('employes.index')->with('success','Fiche mise à jour.');
    }

    public function destroy(Employe $employe)
    {
        // Option : supprimer aussi le User (à valider selon ta politique)
        // $employe->user?->delete();

        $employe->delete();
        return redirect()->route('employes.index')->with('success', 'Employé supprimé.');
    }
}
