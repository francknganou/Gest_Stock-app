<?php

namespace App\Http\Controllers;

use App\Models\Mouvement;
use App\Models\Boutique;
use App\Models\Magasin;
use Illuminate\Http\Request;
use App\Models\Article;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Carbon\Carbon;
use App\Models\Employe;
use App\Models\User;

class MouvementController extends Controller
{
    // INDEX - Admin ou employé
    
    public function index(Request $request)
    {
        $this->authorize('viewAny', Mouvement::class);

        $user = auth()->user();

        // Base query selon le rôle
        if (auth()->user()->isAdmin() || auth()->user()->isComptable()) {
            $q = Mouvement::with(['article','boutique','magasin','user'])
                ->orderBy('date','desc');
            // listes pour filtres (toutes)
            $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
            $employes  = Employe::orderBy('nom')->get(['id','nom']);
        } 
        elseif (auth()->user()->isComptable()) {
            $q = Mouvement::with(['article','boutique','magasin','user'])->orderBy('date','desc');
            if ($uid = $request->query('user_id')) {
                $q->where('user_id', $uid);
            }
            // pour le select des utilisateurs
            $users = \App\Models\User::orderBy('name')->get(['id','name','role']);
        }
        // Cas employé : seulement sa boutique
        else {
            $boutiqueId = optional(auth()->user()->employe)->boutique_id;
            $q = Mouvement::with(['article','boutique','magasin','user'])
                ->where(function($qq) use($user, $boutiqueId){
                    $qq->where('user_id',$user->id);
                    if($boutiqueId) $qq->orderBy('boutique_id','$boutiqueId');
                })
                ->orderBy('date','desc');

            // listes pour filtres (restreintes à sa boutique)
            $boutiques = Boutique::where('id', $boutiqueId)
                ->get(['id','nom']);
            $employes  = Employe::where('boutique_id', $boutiqueId)
                ->orderBy('nom')->get(['id','nom']);
        }

        // Articles (adapte si ta colonne s'appelle "designation" au lieu de "nom")
        $articles = Article::orderBy('nom')->get(['id','nom']);

        // filtres existants…
        if ($week = $request->query('week')) {
            [$y,$w] = explode('-W',$week);
            $start = now()->setISODate((int)$y,(int)$w)->startOfWeek();
            $end   = (clone $start)->endOfWeek();
            $q->whereBetween('date', [$start,$end]);
        }

        // filtre “utilisateur” visible seulement pour comptable
        $isComptable = method_exists($user, 'isComptable')
            ? $user->isComptable()
            : ($user && $user->role === 'comptable');

        if ($isComptable && ($uid = $request->query('user_id'))) {
            $q->where('user_id', $uid);
        }

        if (($t   = $request->query('type')) !== null && $t !== '') { $q->where('type', $t); }
        if ($b    = $request->query('boutique_id')) { $q->where('boutique_id', $b); }
        if ($a    = $request->query('article_id'))  { $q->where('article_id', $a); }
        if ($m    = $request->query('magasin_id'))  { $q->where('magasin_id', $m); }

        // Paginer sur le builder (surtout pas après un ->get())
        $mouvements = $q->paginate(20)->withQueryString();

        // listes pour filtres
        $boutiques = \App\Models\Boutique::orderBy('nom')->get(['id','nom']);
        $employes  = \App\Models\Employe::orderBy('nom')->get(['id','nom']);
        $articles  = \App\Models\Article::orderBy('nom')->get(['id','nom']);
        $users     = \App\Models\User::orderBy('name')->get(['id','name','role']); // pour comptable

        return view('mouvements.index', compact('mouvements','boutiques','employes','articles','users'));
    }


    // ================== LISTE EMPLOYÉ ==================
    public function employe(Request $request)
    {
        $this->authorize('viewAny', Mouvement::class);

        $emp        = auth()->user()->employe;              // relation user->employe
        $boutiqueId = optional($emp)->boutique_id;          // boutique affectée

        // Base : mouvements de SA boutique
        $q = Mouvement::with(['article','boutique','magasin','user'])
            ->where('boutique_id', $boutiqueId)
            ->orderBy('date','desc');

        // Filtres ----------------------------------------
        if ($week = $request->query('week')) {
            // format attendu : YYYY-Www (ex: 2025-W41)
            $parts = explode('-W', $week);
            if (count($parts) === 2) {
                $year = (int)$parts[0];
                $isoWeek = (int)$parts[1];
                $start = Carbon::now()->setISODate($year, $isoWeek)->startOfWeek();
                $end   = (clone $start)->endOfWeek();
                $q->whereBetween('date', [$start, $end]);
            }
        }
        if ($from = $request->query('from'))       $q->whereDate('date', '>=', $from);
        if ($to   = $request->query('to'))         $q->whereDate('date', '<=', $to);
        if ($t    = $request->query('type'))       $q->where('type', $t);
        if ($a    = $request->query('article_id')) $q->where('article_id', $a);

        $mouvements = $q->paginate(20)->withQueryString();

        // Listes pour les filtres (limitées à sa boutique là où ça a du sens)
        $boutiques = Boutique::where('id', $boutiqueId)->get(['id','nom']);
        // si tu veux lister seulement les collègues de la même boutique :
        // $employes  = \App\Models\Employe::where('boutique_id', $boutiqueId)->orderBy('nom')->get(['id','nom']);
        $employes  = []; // ton index.blade.php n’en a pas forcément besoin côté employé

        // Choix du libellé d’article (nom vs designation)
        $articleCol = Schema::hasColumn('articles','nom')
            ? 'nom'
            : (Schema::hasColumn('articles','designation') ? 'designation' : 'id');

        $articles = Article::orderBy($articleCol)
            ->get(['id', $articleCol.' as nom']);

        return view('mouvements.index', [
            'mouvements' => $mouvements,
            'week'       => $week ?? null,
            'filters'    => $request->only(['from','to','type','article_id']),
            'boutiques'  => $boutiques,
            'employes'   => $employes,
            'articles'   => $articles,
        ]);
    }


    // ================== FORMULAIRE EMPLOYÉ ==================
    public function create()
    {
        $this->authorize('create', Mouvement::class);

        $emp        = auth()->user()->employe;
        $boutiqueId = optional($emp)->boutique_id;

        $col = Schema::hasColumn('articles','nom')
            ? 'nom'
            : (Schema::hasColumn('articles','designation') ? 'designation' : 'id');

        $articles      = Article::orderBy($col)->get(['id', $col.' as nom']);
        $destBoutiques = Boutique::where('id','!=',$boutiqueId)->orderBy('nom')->get(['id','nom']);
        $magasins      = Magasin::orderBy('nom')->get(['id','nom']);
        $boutiques    = Boutique::when($boutiqueId, fn($q)=>$q->where('id','!=',$boutiqueId))
            ->orderBy('nom')
            ->get(['id','nom']);

    // (optionnel) tu peux garder destBoutiques si la vue l’utilise ailleurs
    $destBoutiques = $boutiques;

        // La vue doit contenir un input hidden name="boutique_id" value="{{ $boutiqueId }}"
        return view('mouvements.create', compact(
            'articles','destBoutiques','boutiques','magasins','boutiqueId'
        ));
    }


    // ================== ENREGISTREMENT EMPLOYÉ ==================
    public function store(Request $request)
    {
        $this->authorize('create', Mouvement::class);

        $emp        = auth()->user()->employe;
        $boutiqueId = optional($emp)->boutique_id;

        // Champs de base (communs)
        $base = $request->validate([
            'article_id' => 'required|exists:articles,id',
            'quantite'   => 'required|integer|min:1',
            'notes'      => 'nullable|string',
            // on ne fait PAS confiance à "type" envoyé par le client : on le déduit du scénario
        ]);

        // Scénario de mouvement (compatibles avec Laravel < 10.17)
        $prov = (string) $request->input('provenance', '');

        // Employé : ces scénarios sont autorisés
        $allowed = ['magasin_to_me','boutique_to_me','me_to_other','return_from_me'];
        abort_unless(in_array($prov, $allowed, true), 403);

        // Payload commun
        $payload = [
            'article_id'  => (int) $base['article_id'],
            'quantite'    => (int) $base['quantite'],
            'boutique_id' => $boutiqueId,       // sécurisé côté serveur
            'user_id'     => auth()->id(),
        ];
        if (\Schema::hasColumn('mouvements', 'date')) {
            $payload['date'] = now();
        }
        if (\Schema::hasColumn('mouvements', 'notes')) {
            $payload['notes'] = $base['notes'] ?? null;
        }

        $userBoutiqueId = optional(auth()->user()->employe)->boutique_id; // admin peut ne pas en avoir
        $targetBoutiqueId = $validated['boutique_id'] ?? $userBoutiqueId;

        // Admin : interdit de créer dans une autre boutique que la sienne si $userBoutiqueId existe
        if (auth()->user()->role === 'admin' && $userBoutiqueId && (int)$targetBoutiqueId !== (int)$userBoutiqueId) {
            abort(403, "Création de mouvement interdite dans une boutique différente.");
        }

        // Employés : forcer boutique = la leur
        if (in_array(auth()->user()->role, ['employe','comptable_secondaire'])) {
            $validated['boutique_id'] = $userBoutiqueId ?: abort(403, 'Aucune boutique liée.');
        }

        // Règles spécifiques par scénario + enrichissement du payload
        switch ($prov) {
            case 'magasin_to_me':
                $request->validate([
                    'magasin_id' => ['required','exists:magasins,id'],
                ]);
                $payload['type']       = 'entree';
                $payload['magasin_id'] = (int) $request->input('magasin_id');
                break;

            case 'boutique_to_me':
                $request->validate([
                    'origin_boutique_id' => [
                        'required','exists:boutiques,id',
                        Rule::notIn([$boutiqueId]), // pas ma propre boutique en source
                    ],
                ]);
                $payload['type'] = 'entree';

                // Si tu as la colonne origin_boutique_id en DB, décommente :
                // if (\Schema::hasColumn('mouvements','origin_boutique_id')) {
                //     $payload['origin_boutique_id'] = (int) $request->input('origin_boutique_id');
                // } else {
                //     $payload['notes'] = trim(($payload['notes'] ?? '').' | Source boutique #'.(int)$request->input('origin_boutique_id'));
                // }
                break;

            case 'me_to_other':
                $request->validate([
                    'destination_boutique_id' => [
                        'required','exists:boutiques,id',
                        Rule::notIn([$boutiqueId]), // pas ma propre boutique en destination
                    ],
                ]);
                $payload['type']                    = 'sortie';
                $payload['destination_boutique_id'] = (int) $request->input('destination_boutique_id');
                break;

            case 'return_from_me':
                $request->validate([
                    'destination_boutique_id' => [
                        'required','exists:boutiques,id',
                        Rule::notIn([$boutiqueId]),
                    ],
                ]);
                $payload['type']                    = 'retour';
                $payload['destination_boutique_id'] = (int) $request->input('destination_boutique_id');
                break;
        }

        Mouvement::create($payload);

        return redirect()
            ->route('employe.mouvements')
            ->with('success', 'Mouvement enregistré.');
    }


    // =============== ALIAS (si tes routes pointent encore vers *Employe) ===============
    public function indexEmploye(Request $request) 
    { 
        return $this->employe($request); 
    }
    public function createEmploye()                 
    { 
        return $this->create(); 
    }
    public function storeEmploye(Request $request)  
    {
        return $this->store($request); 
    }

    public function createRouter()
    {
        $role = strtolower(auth()->user()->role);

        if ($role === 'admin') {
            return redirect()->route('mouvements.create_admin');
        } elseif ($role === 'comptable') {
            return redirect()->route('mouvements.create_comptable');
        } elseif ($role === 'employe') {
            return redirect()->route('mouvements.create_employe');
        } elseif ($role === 'comptable_secondaire') {
            abort(403, 'Accès refusé');
        } else {
            abort(403);
        }

    }


    // ADMIN
    public function createAdmin()
    {
        $this->authorize('create', Mouvement::class);

        // Listes pour le formulaire
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        $magasins  = Magasin::orderBy('nom')->get(['id','nom']);
        $employes  = Employe::orderBy('nom')->get(['id','nom']);
        $users    = User::orderBy('name')->get(['id','name','role']);

        // Colonne d’affichage des articles : "designation" sinon "nom", sinon fallback sur id
        $articleOrderCol = Schema::hasColumn('articles', 'designation') ? 'designation'
                        : (Schema::hasColumn('articles', 'nom') ? 'nom' : 'id');

        // On récupère id + libellé d’affichage (aliased en "label" pour la vue)
        if ($articleOrderCol === 'designation') {
            $articles = Article::orderBy('designation')->get(['id','designation as label']);
        } elseif ($articleOrderCol === 'nom') {
            $articles = Article::orderBy('nom')->get(['id','nom as label']);
        } else {
            $articles = Article::orderBy('id')->get(['id']);
            // Si tu veux, tu peux aussi créer un "label" synthétique ici
        }

        return view('mouvements.create_admin', compact(
            'boutiques','magasins','articles','employes','users', 'articleOrderCol'
        ));
    }

    public function storeAdmin(Request $request)
    {
        $this->authorize('create', Mouvement::class);

        $validated = $request->validate([
            'provenance'     => 'required|in:magasin_to_boutique,boutique_to_boutique_in,boutique_to_boutique_out',
            'type'        => 'required|in:entree,sortie,retour',
            'article_id'  => 'required|exists:articles,id',
            'quantite'    => 'required|numeric|min:1',
            'boutique_id' => 'nullable|exists:boutiques,id',
            'magasin_id'  => 'nullable|exists:magasins,id',
            'user_id'  => 'required|exists:users,id',
            'notes'       => 'nullable|string|max:1000',
            'date'        => 'nullable|date',
            'origin_boutique_id'     => 'nullable|exists:boutiques,id',
            'destination_boutique_id'=> 'nullable|exists:boutiques,id',
        ]);

        $data = [
            'user_id'     => $v['user_id'],
            'article_id'  => $v['article_id'],
            'quantite'    => $v['quantite'],
            'date'        => now(),
            'notes'       => $v['notes'] ?? null,
            // on mettra boutique_id / magasin_id / destination_boutique_id selon le cas
        ];

        switch ($v['provenance']) {
            case 'magasin_to_boutique':
                // Entrée dans la boutique_id depuis magasin_id
                if (empty($v['magasin_id'])) {
                    return back()->withErrors(['magasin_id' => 'Sélectionne le magasin source.'])->withInput();
                }
                $data['type']       = 'entree';
                $data['boutique_id']= $v['boutique_id'];   // boutique qui reçoit
                $data['magasin_id'] = $v['magasin_id'];    // magasin source
                break;

            case 'boutique_to_boutique_in':
                // Entrée dans la boutique_id depuis origin_boutique_id
                if (empty($v['origin_boutique_id'])) {
                    return back()->withErrors(['origin_boutique_id' => 'Sélectionne la boutique source.'])->withInput();
                }
                $data['type']       = 'entree';
                $data['boutique_id']= $v['boutique_id'];         // boutique qui reçoit
                // si tu as la colonne origin_boutique_id, décommente :
                // $data['origin_boutique_id'] = $v['origin_boutique_id'];
                $data['notes'] = trim(($data['notes']??'').' | Source boutique #'.$v['origin_boutique_id']);
                break;

            case 'boutique_to_boutique_out':
                // Sortie de la boutique_id vers destination_boutique_id
                if (empty($v['destination_boutique_id'])) {
                    return back()->withErrors(['destination_boutique_id' => 'Sélectionne la boutique destination.'])->withInput();
                }
                $data['type']                    = 'sortie';
                $data['boutique_id']            = $v['boutique_id'];            // boutique qui envoie (source)
                $data['destination_boutique_id']= $v['destination_boutique_id']; // destination
                break;
        }
        $validated['user_id'] =$validated['user_id'] ?? auth()->id();
        $validated['date'] = now();
        // Si pas de date fournie et que ta colonne `date` est NOT NULL
        if (Schema::hasColumn('mouvements', 'date')) {
            $validated['date'] = now();
        }
        if (!Schema::hasColumn('mouvements', 'notes')) {
            unset($validated['notes']);
        }

        if (Schema::hasColumn('mouvements', 'user_id')) {
        $validated['user_id'] = auth()->id();
        }

        // ⚠️ AJOUTER 'date' (comme pour storeEmploye)
        if (Schema::hasColumn('mouvements', 'date')) {
            // Si ta colonne est DATETIME :
            $validated['date'] = now();
            // Si c'est de type DATE, préfère :
            // $validated['date'] = now()->toDateString();
        }

        Mouvement::create($validated);

        return redirect()->route('mouvements.index')->with('success', 'Mouvement créé.');
    }

    // Edition (admin uniquement)
    public function edit(Mouvement $mouvement)
    {
        $this->authorize('update', $mouvement);

        // mêmes données que pour le form de création
        $articles  = Article::orderBy('nom')->get();
        $boutiques = Boutique::orderBy('nom')->get();
        $magasins  = Magasin::orderBy('nom')->get();
        $employes  = Employe::orderBy('nom')->get();
        $boutiqueId = $mouvement->boutique_id;
        $destBoutiques = Boutique::where('id','!=',$boutiqueId)
            ->orderBy('nom')->get(['id','nom']);

        // on réutilise le formulaire de création
        return view('mouvements.edit', compact(
            'mouvement',
            'articles',
            'boutiques',
            'magasins',
            'employes',
            'boutiqueId',
            'destBoutiques'
        ));
    }

    public function update(Request $request, Mouvement $mouvement)
    {
        $this->authorize('update', $mouvement);

        $request->validate([
            'type'        => 'required|in:entree,sortie,retour',
            'article_id'  => 'required|exists:articles,id',
            'quantite'    => 'required|integer|min:1',
            'boutique_id' => 'required|exists:boutiques,id',
            'magasin_id'  => 'nullable|exists:magasins,id',
        ]);

        $mouvement->update($request->only([
            'type','article_id','quantite','boutique_id','magasin_id','notes'
        ]));

        return redirect()->route('mouvements.index')->with('success','Mouvement mis à jour.');
    }

    private function articleOrderColumn(): string
    {
        $candidates = ['designation','nom','name','libelle','titre'];
        foreach ($candidates as $col) {
            if (Schema::hasColumn('articles', $col)) {
                return $col;
            }
        }
        return 'id';
    }

    public function storeComptable(\Illuminate\Http\Request $request)
    {
        $this->authorize('create', Mouvement::class);

        // ⚠ “magasins seulement” => magasin_id OBLIGATOIRE
        $validated = $request->validate([
            'type'        => 'required|in:entree,sortie,retour',
            'article_id'  => 'required|exists:articles,id',
            'quantite'    => 'required|integer|min:1',
            'magasin_id'  => 'required|exists:magasins,id', // <—
            // Ton schéma impose boutique_id NOT NULL, donc on le demande aussi :
            'boutique_id' => 'required|exists:boutiques,id',
            'notes'       => 'nullable|string',
            'date'        => 'nullable|date',
        ]);

        if (Schema::hasColumn('mouvements', 'user_id')) {
            $validated['user_id'] = auth()->id();
        }

        // si 'date' non fourni et colonne existe => now()
        if (\Illuminate\Support\Facades\Schema::hasColumn('mouvements', 'date')) {
            $validated['date'] = $validated['date'] ?? now();
        }

        Mouvement::create($validated);

        return redirect()->route('comptable.mouvements')->with('success','Mouvement enregistré (comptable).');
    }

    public function print(Request $request)
    {
        $this->authorize('viewAny', Mouvement::class);

        if (auth()->user()->isAdmin() || auth()->user()->isComptable()) {
            $q = \App\Models\Mouvement::with(['article','boutique','magasin','user'])->orderBy('date','desc');
        } else {
            $boutiqueId = optional(auth()->user()->employe)->boutique_id;
            $q = \App\Models\Mouvement::with(['article','boutique','magasin','user'])
                ->where('boutique_id', $boutiqueId)->orderBy('date','desc');
        }

        // mêmes filtres que la liste
        if ($from = $request->query('from'))        $q->whereDate('date','>=',$from);
        if ($to   = $request->query('to'))          $q->whereDate('date','<=',$to);
        if ($t    = $request->query('type'))        $q->where('type',$t);
        if ($b    = $request->query('boutique_id')) $q->where('boutique_id',$b);
        if ($m    = $request->query('magasin_id'))  $q->where('magasin_id',$m);

        $mouvements = $q->get();

        return view('mouvements.print', compact('mouvements'));
    }

    public function destroy(Mouvement $mouvement)
    {
        $this->authorize('delete', $mouvement);
        $mouvement->delete();

        return redirect()
            ->route('mouvements.index')
            ->with('success', 'Mouvement supprimé.');
    }
}

