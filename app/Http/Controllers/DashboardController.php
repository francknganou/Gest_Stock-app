<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Http\Request;
use Carbon\CarbonImmutable;
use App\Models\Mouvement;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use App\Models\Article;
use App\Models\User;
use App\Models\Employe;
use App\Models\Categorie;
use App\Models\Boutique;
use App\Models\Notification;
use App\Models\Magasin;
use App\Models\Vente;
use App\Models\VenteLigne;
use App\Models\Inventaire;

class DashboardController extends Controller
{

    /** Page unique du dashboard (même vue pour tous les rôles) */
    public function index(Request $request)
    {
        $user = Auth::user();

        // Rôles
        $isAdmin     = $user->role === 'admin';
        $isComptable = $user->role === 'comptable';
        $isEmploye   = in_array($user->role, ['employe','comptable_secondaire'], true);

        $employeesCount = $isAdmin ? \App\Models\Employe::count() : null;

        // Listes filtres
        $boutiques  = Boutique::orderBy('nom')->get(['id','nom']);
        $magasins   = Magasin::orderBy('nom')->get(['id','nom']);
        $employes   = User::orderBy('name')->get(['id','name']);
        $categories = Categorie::orderBy('nom')->get(['id','nom']);
        $articles   = Article::orderBy('nom')->get(['id','nom']);

        // Filtres sélectionnés (⚠️ aligne bien le name="period" dans la vue)
        $week        = $request->query('week', now()->format('o-\WW'));
        $period      = $request->query('period', 'week'); // day | week | month
        $boutiqueId  = $request->query('boutique_id');
        $magasinId   = $request->query('magasin_id');
        $employeId   = $request->query('employe_id');
        $categorieId = $request->query('categorie_id');

        // Période
        if ($period === 'day') {
            $start = Carbon::today()->startOfDay();
            $end   = Carbon::today()->endOfDay();
        } elseif ($period === 'month') {
            $start = now()->startOfMonth();
            $end   = now()->endOfMonth();
        } else {
            [$year, $isoWeek] = explode('-W', $week);
            $start = Carbon::now()->setISODate((int)$year, (int)$isoWeek)->startOfWeek();
            $end   = (clone $start)->endOfWeek();
        }

        // Colonne date à utiliser (date ou created_at)
        $dateCol = Schema::hasColumn('mouvements', 'date') ? 'date' : 'created_at';

        // Requête mouvements
        $q = \App\Models\Mouvement::with(['article','boutique','magasin','user'])
            ->whereBetween($dateCol, [$start, $end]);

        if ($boutiqueId)  $q->where('boutique_id', $boutiqueId);
        if ($magasinId)   $q->where('magasin_id',  $magasinId);
        if ($employeId)   $q->where('user_id',     $employeId);
        if ($categorieId) {
            $q->whereHas('article', fn($qq) => $qq->where('categorie_id', $categorieId));
        }

        // Restriction employé : force SA boutique
        if ($isEmploye) {
            $empBoutiqueId = optional($user->employe)->boutique_id;
            if ($empBoutiqueId) {
                $q->where('boutique_id', $empBoutiqueId);
                $boutiqueId = $empBoutiqueId; // reflète le filtre dans la vue
            }
        }

        $mouvements = $q->get();

        // KPIs
        $articlesSuivis = $mouvements->pluck('article_id')->filter()->unique()->count();
        $entreesSemaine = $mouvements->whereIn('type',['entree','retour'])->sum('quantite');
        $sortiesSemaine = $mouvements->where('type','sortie')->sum('quantite');

        // Stock actuel global
        $stockInitial = \App\Models\Article::sum(DB::raw('COALESCE(stock_initial,0)'));
        $totalEntrees = \App\Models\Mouvement::whereIn('type',['entree','retour'])->sum('quantite');
        $totalSorties = \App\Models\Mouvement::where('type','sortie')->sum('quantite');
        $stockActuel  = $stockInitial + $totalEntrees - $totalSorties;

        // ------- Flux hebdo (labels + datasets) -------
        $labels  = [];
        $entrees = [];
        $sorties = [];

        foreach (CarbonPeriod::create($start->copy()->startOfDay(), $end->copy()->endOfDay()) as $day) {
            $labels[] = $day->format('d/m');

            $dayMouv = $mouvements->filter(function($m) use ($day, $dateCol) {
                $dt = $m->$dateCol ?? $m->created_at;
                return $dt && Carbon::parse($dt)->isSameDay($day);
            });

            $entrees[] = $dayMouv->whereIn('type',['entree','retour'])->sum('quantite');
            $sorties[] = $dayMouv->where('type','sortie')->sum('quantite');
        }

        // ------- Inventaires en % : Vendus vs Restants -------

        $inventairesCount = class_exists(\App\Models\Inventaire::class)
            ? \App\Models\Inventaire::count()
            : 0;
        // base = stock initial + entrées cumulées
        $baseUnits = max(1, $stockInitial + $totalEntrees); // évite division par 0
        $soldUnits = min($baseUnits, $totalSorties);
        $leftUnits = max(0, $baseUnits - $soldUnits);

        $inventoryLabels = ['Vendus', 'Restants'];
        $inventoryPerc   = [
            round(($soldUnits / $baseUnits) * 100, 1),
            round(($leftUnits / $baseUnits) * 100, 1),
        ];

        // ------- Top 10 articles vendus (%) -------
        $top10 = [];
        $haveVentes = class_exists(\App\Models\LigneVente::class) && class_exists(\App\Models\Vente::class);

        if ($haveVentes) {
            // via lignes de vente
            $lv = \App\Models\LigneVente::query()
                ->select(['article_id', DB::raw('SUM(quantite) as qte')])
                ->whereHas('vente', function($v) use($start,$end,$boutiqueId,$employeId){
                    $v->whereBetween('created_at', [$start,$end]);
                    if ($boutiqueId) $v->where('boutique_id',$boutiqueId);
                    if ($employeId)  $v->where('user_id',$employeId);
                })
                ->groupBy('article_id')
                ->orderByDesc('qte')
                ->limit(10)
                ->get();

            $totalSold = max(1, (int)$lv->sum('qte'));
            foreach ($lv as $row) {
                $art = $articles->firstWhere('id', $row->article_id);
                $top10[] = [
                    'article'  => $art->nom ?? ('Article #'.$row->article_id),
                    'percent'  => round(($row->qte / $totalSold) * 100, 1),
                    'quantity' => (int)$row->qte,
                ];
            }
        } else {
            // fallback: mouvements "sortie" sur la période
            $mv = \App\Models\Mouvement::query()
                ->select(['article_id', DB::raw('SUM(quantite) as qte')])
                ->where('type','sortie')
                ->whereBetween($dateCol, [$start,$end]);

            if ($boutiqueId) $mv->where('boutique_id', $boutiqueId);
            if ($employeId)  $mv->where('user_id', $employeId);
            if ($categorieId) {
                $mv->whereHas('article', fn($qq) => $qq->where('categorie_id', $categorieId));
            }

            $mv = $mv->groupBy('article_id')->orderByDesc('qte')->limit(10)->get();

            $totalSold = max(1, (int)$mv->sum('qte'));
            foreach ($mv as $row) {
                $art = $articles->firstWhere('id', $row->article_id);
                $top10[] = [
                    'article'  => $art->nom ?? ('Article #'.$row->article_id),
                    'percent'  => round(($row->qte / $totalSold) * 100, 1),
                    'quantity' => (int)$row->qte,
                ];
            }
        }

        // Vue (on passe bien les datasets manquants)
        return view('dashboard_old', compact(
            'boutiques','magasins','employes','articles','categories',
            'articlesSuivis','entreesSemaine','sortiesSemaine','stockActuel',
            'labels','entrees','sorties','week','period','start','end',
            'boutiqueId','magasinId','employeId','categorieId','isAdmin','employeesCount',
            'inventoryLabels','inventoryPerc','top10','inventairesCount'
        ));
    }

    public function metrics(Request $request)
    {
        $startOfWeek =  Carbon::now()->startOfWeek(); // Lundi
        $endOfWeek   =  Carbon::now()->endOfWeek();
        $last30      =  Carbon::now()->subDays(30);

        // === KPI ===
        $inventoriesCount = class_exists(   Inventaire::class) ?  Inventaire::count() : 0;

        // Articles "suivis" = nb d'articles distincts ayant eu un mouvement sur 30j (sur la colonne "date")
        $trackedArticles = \App\Models\Mouvement::where('date', '>=', $last30)
            ->distinct('article_id')
            ->count('article_id');

        // Semaine en cours (utiliser "date" au lieu de created_at)
        $entriesWeek = \App\Models\Mouvement::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->whereIn('type', ['entree','retour'])
            ->sum('quantite');

        $exitsWeek = \App\Models\Mouvement::whereBetween('date', [$startOfWeek, $endOfWeek])
            ->where('type', 'sortie')
            ->sum('quantite');

        // Stock total = stock_initial + Σ(entrees/retours) - Σ(sorties) (toutes périodes)
        $stockInitial = \App\Models\Article::sum(\DB::raw('COALESCE(stock_initial,0)'));
        $totalEntrees = \App\Models\Mouvement::whereIn('type',['entree','retour'])->sum('quantite');
        $totalSorties = \App\Models\Mouvement::where('type','sortie')->sum('quantite');
        $stockTotal   = (int) ($stockInitial + $totalEntrees - $totalSorties);

        // === Flux hebdomadaires (jour par jour, basé sur "date") ===
        $days = []; $entriesSeries = []; $exitsSeries = [];
        for ($i=6; $i>=0; $i--) {
            $d = \Carbon\Carbon::now()->subDays($i)->startOfDay();
            $e = (clone $d)->endOfDay();
            $days[] = $d->format('d/m');

            $entriesSeries[] = (int) \App\Models\Mouvement::whereBetween('date', [$d,$e])
                ->whereIn('type',['entree','retour'])->sum('quantite');

            $exitsSeries[] = (int) \App\Models\Mouvement::whereBetween('date', [$d,$e])
                ->where('type','sortie')->sum('quantite');
        }

        // === Inventaires en % ===
        // 1) inventaire_lignes → SUM(quantite) par inventaire
        // 2) sinon mouvements.inventaire_id (si existe) → solde approx
        // 3) fallback parts égales (en attendant ton schéma exact)
        $inventoryLabels = collect();
        $inventoryPerc   = collect();

        if (\Illuminate\Support\Facades\Schema::hasTable('inventaire_lignes')) {
            $rows = \DB::table('inventaire_lignes')
                ->join('inventaires','inventaires.id','=','inventaire_lignes.inventaire_id')
                ->select('inventaires.nom as inventory', \DB::raw('SUM(inventaire_lignes.quantite) as qty'))
                ->groupBy('inventaires.nom')->get();
            $sum = max(1, (int)$rows->sum('qty'));
            $inventoryLabels = $rows->pluck('inventory');
            $inventoryPerc   = $rows->map(fn($r)=> round(($r->qty/$sum)*100,1));
        } elseif (\Illuminate\Support\Facades\Schema::hasColumn('mouvements','inventaire_id')) {
            $rows = \DB::table('mouvements')
                ->join('inventaires','inventaires.id','=','mouvements.inventaire_id')
                ->select('inventaires.nom as inventory', \DB::raw("
                    SUM(CASE WHEN mouvements.type IN ('entree','retour') THEN mouvements.quantite
                        WHEN mouvements.type = 'sortie' THEN -mouvements.quantite
                        ELSE 0 END) as qty
                "))
                ->groupBy('inventaires.nom')->get();
            $sumPos = max(1, (int)$rows->sum(fn($r)=> max(0,$r->qty)));
            $inventoryLabels = $rows->pluck('inventory');
            $inventoryPerc   = $rows->map(fn($r)=> round((max(0,$r->qty)/$sumPos)*100,1));
        } else {
            $n = max(1, $inventoriesCount);
            $inventoryLabels = collect(range(1,$n))->map(fn($i)=>"Inventaire $i");
            $inventoryPerc   = collect(array_fill(0,$n, round(100/$n,1)));
        }

        // === Top 10 articles vendus (%) sur 30 jours (Ventes) — ordre croissant ===
        $sold = \DB::table('vente_lignes as vl')
            ->join('ventes as v','v.id','=','vl.vente_id')
            ->join('articles as a','a.id','=','vl.article_id')
            ->where('v.date', '>=', $last30)
            ->groupBy('a.id','a.nom')
            ->select('a.nom as article', \DB::raw('SUM(vl.quantite) as qty'))
            ->get();

        $soldTotal = (int) $sold->sum('qty');
        $top10Asc = $sold->map(function ($r) use ($soldTotal) {
                $pct = $soldTotal > 0 ? round(($r->qty / $soldTotal) * 100, 1) : 0;
                return ['article' => $r->article, 'percent' => $pct];
            })
            ->sortBy('percent')
            ->take(10)
            ->values();

        return response()->json([
            'timestamp' => \Carbon\Carbon::now()->toIso8601String(),
            'kpis' => [
                'inventories'     => (int)$inventoriesCount,
                'trackedArticles' => (int)$trackedArticles,
                'entriesWeek'     => (int)$entriesWeek,
                'exitsWeek'       => (int)$exitsWeek,
                'stockTotal'      => (int)$stockTotal,
            ],
            'weekly_flux' => [
                'labels'  => $days,
                'entries' => $entriesSeries,
                'exits'   => $exitsSeries,
            ],
            'inventory_pie' => [
                'labels' => $inventoryLabels->values(),
                'data'   => $inventoryPerc->values(),
            ],
            'top10' => $top10Asc,
        ]);
    }

    /* ===================== EMPLOYÉ ===================== */
    protected function employeDashboard(Request $request)
    {
        $empId = optional(auth()->user()->employe)->id;


        // L’employé voit ses mouvements (auteur OU lié employe_id)
        $q = Mouvement::with(['article','boutique','magasin','user'])
            ->where(function($qq) use ($empId) {
                $qq->where('user_id', auth()->id());
                if ($empId) {
                    $qq->orWhere('employe_id', $empId);
                }
            })
            ->orderBy('date','desc');

        // Filtres rapides
        if ($week = $request->query('week')) {
            [$year, $isoWeek] = explode('-W', $week);
            $start = Carbon::now()->setISODate((int)$year, (int)$isoWeek)->startOfWeek();
            $end   = (clone $start)->endOfWeek();
            $q->whereBetween('date', [$start, $end]);
        }
        if ($t = $request->query('type')) $q->where('type', $t);

        $mouvements = $q->limit(20)->get();

        // Stats basiques (retour compté comme entrée)
        $baseForStats = Mouvement::whereIn('id', $mouvements->pluck('id')); // même sous-ensemble
        $stats = [
            'entrees' => (clone $baseForStats)->whereIn('type', ['entree','retour'])->sum('quantite'),
            'sorties' => (clone $baseForStats)->where('type', 'sortie')->sum('quantite'),
        ];

        return view('dashboard.employe', compact('mouvements','stats'));
    }

    /* ===================== COMPTABLE ===================== */
    protected function comptableDashboard(Request $request)
    {
        // Semaine ISO par défaut
        if ($week = $request->query('week')) {
            [$year, $isoWeek] = explode('-W', $week);
            $start = Carbon::now()->setISODate((int)$year, (int)$isoWeek)->startOfWeek();
            $end   = (clone $start)->endOfWeek();
        } else {
            $start = Carbon::now()->startOfWeek();
            $end   = Carbon::now()->endOfWeek();
        }

        // --- Revenus (comptabilité) ---
        $revenuJour = \DB::table('vente_lignes as vl')
            ->join('ventes as v','v.id','=','vl.vente_id')
            ->when($request->filled('user_id'), fn($q)=>$q->where('v.user_id',$request->user_id))
            ->when($request->filled('boutique_id'), fn($q)=>$q->where('v.boutique_id',$request->boutique_id))
            ->whereDate('v.date', now()->toDateString())
            ->sum(\DB::raw('vl.quantite * vl.prix_unitaire'));

        // (Option) Revenus des 14 derniers jours pour un graphique
        $revenusLabels = [];
        $revenusValues = [];
        for ($i = 13; $i >= 0; $i--) {
            $d = \Carbon\Carbon::today()->subDays($i);
            $revenusLabels[] = $d->format('d/m');
            $revenusValues[] = \DB::table('vente_lignes as vl')
                ->join('ventes as v','v.id','=','vl.vente_id')
                ->when($request->filled('user_id'), fn($q)=>$q->where('v.user_id',$request->user_id))
                ->when($request->filled('boutique_id'), fn($q)=>$q->where('v.boutique_id',$request->boutique_id))
                ->whereDate('v.date', $d->toDateString())
                ->sum(\DB::raw('vl.quantite * vl.prix_unitaire'));
        }

        // Bilan par utilisateur (lecture seule)
        $rows = DB::table('mouvements as m')
            ->leftJoin('users as u','u.id','=','m.user_id')
            ->select(
                'u.id','u.name','u.role',
                DB::raw("SUM(CASE WHEN m.type IN ('entree','retour') THEN m.quantite ELSE 0 END) as q_entree"),
                DB::raw("SUM(CASE WHEN m.type='sortie' THEN m.quantite ELSE 0 END) as q_sortie")
            )
            ->whereBetween('m.date', [$start, $end])
            ->groupBy('u.id','u.name','u.role')
            ->orderBy('u.name')
            ->get();

        $totalEntrees = $rows->sum('q_entree');
        $totalSorties = $rows->sum('q_sortie');

        // Derniers mouvements (tous)
        $recents = Mouvement::with(['article','boutique','magasin','user'])
            ->whereBetween('date', [$start, $end])
            ->latest('date')
            ->limit(20)
            ->get();

        // Série 14 derniers jours
        $days    = 14;
        $labels  = [];
        $entrees = [];
        $sorties = [];
        for ($i = $days - 1; $i >= 0; $i--) {
            $d = Carbon::today()->subDays($i);
            $labels[]  = $d->format('d/m');
            $entrees[] = Mouvement::whereDate('date', $d->toDateString())
                ->whereIn('type', ['entree','retour'])->sum('quantite');
            $sorties[] = Mouvement::whereDate('date', $d->toDateString())
                ->where('type','sortie')->sum('quantite');
        }

        // Pour le filtre "utilisateur" en vue comptable
        $users = User::orderBy('name')->get(['id','name','role']);

        return view('dashboard.comptable', [
            'labels'       => $labels,
            'entrees'      => $entrees,
            'sorties'      => $sorties,
            'users'        => $users,
            'rows'         => $rows,
            'totalEntrees' => $totalEntrees,
            'totalSorties' => $totalSorties,
            'recents'      => $recents,
            'week'         => $request->query('week', now()->format('o-\WW')),
            'start'        => $start,
            'end'          => $end,
            'revenuJour'     => $revenuJour,
            'revenusLabels'  => $revenusLabels,
            'revenusValues'  => $revenusValues,
        ]);
    }

    /**
     * Endpoint JSON pour alimenter ton graphique hebdo ("diagramme de flux")
     * en fonction des filtres (boutique, magasin, employé, article).
     */
    public function data(Request $request)
    {
        $user = Auth::user();

        // --- Filtres reçus
        $week     = $request->string('week')->toString();      // ex "2025-W43"
        $boutique = $request->integer('boutique_id') ?: null;
        $magasin  = $request->integer('magasin_id')  ?: null;
        $employe  = $request->integer('employe_id')  ?: null;

        // --- Règles d’accès par rôle (sécurité côté back)
        switch ($user->role) {
            case 'admin':
                // tout ok
                break;

            case 'comptable':
                // Semaine + Employés seulement (boutique/magasin ignorés)
                $boutique = null;
                $magasin  = null;
                break;

            default: // 'employe'
                // Employé : pas de filtre Employés/Magasins, Boutique figée à la sienne
                $employe  = null;
                $magasin  = null;
                if ($user->boutique_id) {
                    $boutique = $user->boutique_id;
                }
                break;
        }
    }
}