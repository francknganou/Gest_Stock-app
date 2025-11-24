<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;
use App\Models\Magasin;
use App\Models\Mouvement;
use App\Models\Article;
use App\Models\Boutique;

class MagasinController extends Controller
{
    //
    public function index(Request $request) 
    {
        Gate::authorize('magasins.view'); // admin ou comptable

        $magasins = Magasin::orderBy('nom')->get(['id','nom']);
        $articles = Article::orderBy('nom')->get(['id','nom']);
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);

        // résumé des flux (lecture seule)
        $mouvementsRecents = Mouvement::with(['article','boutique','user','magasin'])
            ->latest('date')->limit(30)->get();

        $canManage = Gate::allows('magasins.manage'); // true pour comptable

        return view('magasins.index', compact(
            'magasins','articles','boutiques','mouvementsRecents','canManage'
        ));
    }

    public function create() {
        return view('magasins.create');
    }

    protected function assertComptable(): void
    {
        if (auth()->user()->role !== 'comptable') {
            abort(403);
        }
    }

    public function store(Request $request) {
        $data = $request->validate([
            'nom'          => ['required','string','max:255','unique:magasins,nom'],
            'localisation' => ['nullable','string','max:255'],
        ]);
        $this->assertComptable();
        $data['user_id'] = auth()->id(); // propriétaire (évite NOT NULL)
        Magasin::create($data);
        return redirect()->route('magasins.index')->with('success','Magasin créé.');
    }

    public function edit(Magasin $magasin) {
        return view('magasins.edit', compact('magasin'));
    }

    public function update(Request $request, Magasin $magasin) {
        $data = $request->validate([
            'nom'          => ['required','string','max:255', Rule::unique('magasins','nom')->ignore($magasin->id)],
            'localisation' => ['nullable','string','max:255'],
        ]);
        $this->assertComptable();
        $magasin->update($data);
        return redirect()->route('magasins.index')->with('success','Magasin mis à jour avec succès.');
    }

    public function destroy(Magasin $magasin) {
        $this->assertComptable();
        $magasin->delete();
        return redirect()->route('magasins.index')->with('success','Magasin supprimé.');
    }

    public function storeStock(Request $request)
    {
        Gate::authorize('magasins.manage'); // seulement comptable

        $data = $request->validate([
            'magasin_id'  => ['required','exists:magasins,id'],
            'article_id'  => ['required','exists:articles,id'],
            'quantite'    => ['required','integer','min:1'],
            'notes'       => ['nullable','string','max:500'],
        ]);

        // … création des entrées de stock + éventuelle écriture Mouvement
        // Mouvement::create([... 'type' => 'entree', 'magasin_id' => $data['magasin_id'], ...]);

        return back()->with('success', 'Stock enregistré.');
    }

    public function storeMouvement(Request $request)
    {
        Gate::authorize('magasins.manage'); // seulement comptable

        $data = $request->validate([
            'type'        => ['required','in:entree,sortie,retour'],
            'magasin_id'  => ['required','exists:magasins,id'],
            'article_id'  => ['required','exists:articles,id'],
            'quantite'    => ['required','integer','min:1'],
            'boutique_id' => ['nullable','exists:boutiques,id'],
            'notes'       => ['nullable','string','max:500'],
        ]);

        // … logique d’écriture du mouvement magasin -> boutique, etc.

        return back()->with('success', 'Mouvement enregistré.');
    }
}
