<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boutique;
use Illuminate\Validation\Rule;

class BoutiqueController extends Controller
{
    //
    public function index()
    {
        $boutiques = Boutique::orderBy('nom')->paginate(15);
        return view('boutiques.index', compact('boutiques'));
    }

    public function create()
    {
        return view('boutiques.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => ['required','string','max:255','unique:boutiques,nom'],
            'localisation' => ['nullable','string','max:255'],
        ]);
        //Associer la boutique au user connecté
        $data['user_id'] = auth()->id();
        // (Optionnel) fallback si localisation vide et colonne NOT NULL en base
        if (!isset($data['localisation']) || $data['localisation'] === '') {
            $data['localisation'] = 'Non renseignée';
        }

        Boutique::create($data);
        return redirect()->route('boutiques.index')->with('success', 'Boutique créée.');
    }

    public function edit(Boutique $boutique)
    {
        return view('boutiques.edit', compact('boutique'));
    }

    public function update(Request $request, Boutique $boutique)
    {
        $data = $request->validate([
            'nom' => ['required','string','max:255', Rule::unique('boutiques','nom')->ignore($boutique->id)],
        ]);

        $boutique->update($data);
        return redirect()->route('boutiques.index')->with('success', 'Boutique mise à jour.');
    }

    public function destroy(Boutique $boutique)
    {
        $boutique->delete();
        return redirect()->route('boutiques.index')->with('success', 'Boutique supprimée.');
    }
}
