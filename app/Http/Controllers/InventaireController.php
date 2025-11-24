<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Inventaire;
use App\Models\Article;
use App\Models\Categorie;
use App\Models\Boutique;
use App\Models\Magasin;
use Illuminate\Support\Facades\Auth;

class InventaireController extends Controller
{
    //
    public function index(Request $request)
    {
        // si tu n'as pas encore de table inventaires, tu peux au début mettre :
        // $inventaires = collect();
        $inventaires = class_exists(\App\Models\Inventaire::class)
            ? Inventaire::with('user')->orderByDesc('created_at')->paginate(20)
            : collect();

        // petit résumé par article
        $articles = Article::orderBy('nom')->get(['id','nom','stock_initial']);

        return view('inventaires.index', compact('inventaires','articles'));
    }

    public function create()
    {
        $user = Auth::user();

        // Seuls Admin + Comptable secondaire peuvent créer un inventaire
        if (!in_array($user->role, ['admin', 'comptable secondaire'])) {
            abort(403);
        }

        $articles    = Article::orderBy('nom')->get(['id','nom','reference']);
        $categories  = Categorie::orderBy('nom')->get(['id','nom']);
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        $magasins  = Magasin::orderBy('nom')->get(['id','nom']);

        return view('inventaires.create', compact('boutiques','magasins','articles','categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'date'                => 'required|date',
            'boutique_id'         => 'nullable|exists:boutiques,id',
            'magasin_id'          => 'nullable|exists:magasins,id',
            'commentaire'         => 'nullable|string|max:5000',
            'article_id'          => 'required|exists:articles,id',
            'reference_code'      => 'nullable|string|max:100',
            'quantite_stock'      => 'required|integer|min:0',
            'quantite_commandee'  => 'nullable|integer|min:0',
            'prix_unitaire'       => 'nullable|numeric|min:0',
            'valeur_totale'       => 'nullable|numeric|min:0',
            'categorie_id'        => 'nullable|exists:categories,id',
            'emplacement'         => 'nullable|string|max:255',
            'etat'                => 'required|in:neuf,usage,endommage',
            'date'                => 'nullable|date',
            'proprietaire'        => 'nullable|string|max:255',
        ]);

        $data['user_id'] = auth()->id();

        // si valeur_totale pas fournie, on la calcule
        if (empty($data['valeur_totale']) && !empty($data['prix_unitaire'])) {
            $q = $data['quantite_stock'] ?? 0;
            $data['valeur_totale'] = $q * $data['prix_unitaire'];
        }
        if (empty($data['date'])) {
            $data['date'] = now()->toDateString();
        }
        Inventaire::create($data);

        return redirect()
            ->route('inventaires.index')
            ->with('success', 'Inventaire créé avec succès.');
    }

    public function show(Inventaire $inventaire)
    {
        // On charge les relations utiles pour l’affichage
        $inventaire->load(['article', 'boutique', 'magasin', 'user']);

        return view('inventaires.show', compact('inventaire'));
    }

    public function edit(Inventaire $inventaire)
    {
        $articles   = Article::orderBy('nom')->get(['id','nom','reference']);
        $categories = Categorie::orderBy('nom')->get(['id','nom']);
        $boutiques  = Boutique::orderBy('nom')->get(['id','nom']);
        $magasins   = Magasin::orderBy('nom')->get(['id','nom']);

        return view('inventaires.edit', compact(
            'inventaire',
            'articles',
            'categories',
            'boutiques',
            'magasins'
        ));
    }

    public function update(Request $request, Inventaire $inventaire)
    {
        $data = $request->validate([
            'date'                => 'required|date',
            'boutique_id'         => 'nullable|exists:boutiques,id',
            'magasin_id'          => 'nullable|exists:magasins,id',
            'commentaire'         => 'nullable|string|max:5000',
            'article_id'          => 'required|exists:articles,id',
            'reference_code'      => 'nullable|string|max:100',
            'quantite_stock'      => 'required|integer|min:0',
            'quantite_commandee'  => 'nullable|integer|min:0',
            'prix_unitaire'       => 'nullable|numeric|min:0',
            'valeur_totale'       => 'nullable|numeric|min:0',
            'categorie_id'        => 'nullable|exists:categories,id',
            'emplacement'         => 'nullable|string|max:255',
            'etat'                => 'required|in:neuf,usage,endommage',
            'date_acquisition'    => 'nullable|date',
            'proprietaire'        => 'nullable|string|max:255',
        ]);

        $data['user_id'] = auth()->id();

        // Calcul automatique de la valeur totale si non fournie
        if (empty($data['valeur_totale']) && !empty($data['prix_unitaire'])) {
            $q = $data['quantite_stock'] ?? 0;
            $data['valeur_totale'] = $q * $data['prix_unitaire'];
        }

        $inventaire->update($data);

        return redirect()
            ->route('inventaires.show', $inventaire)
            ->with('success', 'Inventaire mis à jour avec succès.');
    }
}
