<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\VenteLigne;
use App\Models\Article;
use App\Models\Boutique;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class VenteController extends Controller
{
    //
    public function index(Request $request) 
    {
        $this->authorize('viewAny', Vente::class);
        $user = auth()->user();

        $q = Vente::with(['boutique','user'])
            ->withCount('lignes')
            ->withSum('lignes as quantite_totale','quantite')
            ->orderByDesc('created_at');

        // --- Filtres pour Admin & Comptable (et les autres si tu veux) ---

        // Boutique
        if ($request->filled('boutique_id')) {
            $q->where('boutique_id', $request->boutique_id);
        }

        // Vendeur (ID user)
        if ($request->filled('user_id')) {
            $q->where('user_id', $request->user_id);
        }

        // Dates : on accepte "from/to" ET "du/au" (pour ton ancien formulaire)
        $from = $request->input('from') ?: $request->input('du');
        $to   = $request->input('to')   ?: $request->input('au');

        if ($from) {
            $q->whereDate('date', '>=', $from);
        }

        if ($to) {
            $q->whereDate('date', '<=', $to);
        }

        // --- Restriction pour l'employé : toujours sa boutique uniquement ---
        if ($user && $user->role === 'employe') {
            $boutiqueId = optional($user->employe)->boutique_id;
            if ($boutiqueId) {
                $q->where('boutique_id', $boutiqueId);
            }
        }
        if (auth()->user()->role === 'comptable_secondaire') {
            $boutiqueId = optional(auth()->user()->employe)->boutique_id;
            $q->where('boutique_id', $boutiqueId);
        }
        
        // Comptable : lecture libre (policy viewAny ok)

        $ventes = $q->paginate(20)->withQueryString();
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);

        return view('ventes.index', compact('ventes','boutiques'));
    }

    public function create() 
    {
        $this->authorize('create', Vente::class);

        if (auth()->user()->role==='employe') {
            $boutique = optional(auth()->user()->employe)->boutique;
            $boutiques = collect([$boutique])->filter();
        } else {
            $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        }
        $articles = Article::select([
            'id',
            'nom',
            'base_price',
            DB::raw('COALESCE(stock_initial,0) AS stock_disponible'),
        ])
        ->orderBy('nom')
        ->get();

        $boutique_defaut_id = optional(auth()->user()->employe)->boutique_id;
        return view('ventes.create', compact('boutiques','articles','boutique_defaut_id'));
    }

    public function store(Request $request) 
    {
        $this->authorize('create', Vente::class);

        $data = $request->validate([
            'boutique_id'           => ['required','exists:boutiques,id'],
            'client'                => ['nullable','string','max:255'],
            'article_id'            => ['required','exists:articles,id'],
            'quantite'              => ['required','integer','min:1'],
            'prix_unitaire'         => ['nullable','numeric','min:0'], // si non envoyé, on prendra le prix boutique
        ]);

        $user = auth()->user();

        // employé forcé dans sa boutique
        if ($user->role==='employe') {
            $boutiqueId = optional($user->employe)->boutique_id;
            $data['boutique_id'] = $boutiqueId;
        }

        $vente = DB::transaction(function () use ($data, $user) {
            // On verrouille l’article le temps de la vente (sécurité stock)
            $article = Article::lockForUpdate()->findOrFail($data['article_id']);

            // Prix par défaut
            $price = $data['prix_unitaire'] ?? ($article->base_price ?? 0);
            $totalLigne = $price * $data['quantite'];

            // Vérif stock si tu gères ça ici
            if (isset($article->stock_initial) && $article->stock_initial < $data['quantite']) {
                throw \Illuminate\Validation\ValidationException::withMessages([
                    'quantite' => 'Stock insuffisant pour cet article.'
                ]);
            }
            //Création de la vente
            $vente = Vente::create([
                'boutique_id' => $data['boutique_id'],
                'user_id'     => $user->id,
                'client'      => $data['client'] ?? null,
                'total_ht'    => 0,
                'total_ttc'   => $totalLigne,
                'date'        => now(),
            ]);

            //2) Création de la LIGNE de vente
            VenteLigne::create([
                'vente_id'     => $vente->id,
                'article_id'   => $article->id,
                'quantite'     => $data['quantite'],
                'prix_unitaire'=> $price,
                'total_ligne'  => $totalLigne,
            ]);
        
        
            // décrémente le stock si tu le fais ici
            if (isset($article->stock_initial)) {
                $article->decrement('stock_initial', $data['quantite']);
            }

            return $vente;
        });

        return redirect()
            ->route('ventes.index')
            ->with('success','Vente enregistrée.');
    }

    public function show(Vente $vente) 
    {
        $this->authorize('view', $vente);
        $vente->load(['boutique','user','lignes.article']);
        return view('ventes.show', compact('vente'));
    }

    public function print(Vente $vente)
    {
        // mêmes droits que "voir"
        $this->authorize('view', $vente);

        // on charge les relations nécessaires
        $vente->load(['boutique', 'user', 'lignes.article']);

        // on réutilise la vue "show" mais en mode impression
        return view('ventes.show', [
            'vente'     => $vente,
            'modePrint' => true,
        ]);
    }

}
