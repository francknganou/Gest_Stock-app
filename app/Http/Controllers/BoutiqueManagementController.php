<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Boutique;
use App\Models\Mouvement;
use App\Models\Article;
use App\Models\User;
use App\Models\Vente;
use Carbon\Carbon;

class BoutiqueManagementController extends Controller
{
    //
    public function index()
    {
        // 2e colonne latérale : liste de toutes les boutiques
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        return view('mgmt.boutiques.index', compact('boutiques'));
    }

    public function show(Boutique $boutique, Request $request)
    {
        // Vue “d’ensemble” : tout ce que tu as demandé (admin)
        $today = Carbon::today();

        $articles   = Article::orderBy('nom')
            ->whereHas('mouvements', fn($q)=>$q->where('boutique_id',$boutique->id))
            ->get();

        $mouvementsJour = Mouvement::with(['article','user','magasin'])
            ->where('boutique_id',$boutique->id)
            ->whereDate('date', $today)
            ->latest('date')->get();

        $ventes = Vente::with(['user'])
            ->where('boutique_id',$boutique->id)
            ->latest('date')->limit(50)->get();
        $ventesTotal = $ventes->sum('montant_ttc') ?? 0;

        $employes = User::whereHas('employe', fn($q)=>$q->where('boutique_id',$boutique->id))
            ->orderBy('name')->get(['id','name','role']);

        return view('mgmt.boutiques.show', compact(
            'boutique','articles','mouvementsJour','ventes','ventesTotal','employes'
        ));
    }

    /* — Comptable : panneaux séparés — */

    public function tabMouvements(Boutique $boutique)
    {
        $mouvements = Mouvement::with(['article','user','magasin'])
            ->where('boutique_id',$boutique->id)
            ->latest('date')->paginate(30);

        return view('mgmt.boutiques.tabs.mouvements', compact('boutique','mouvements'));
    }

    public function tabArticles(Boutique $boutique)
    {
        // Stock écoulé / restant simple : sorties vs (initial + entrées)
        $articles = Article::orderBy('nom')->get()->map(function($a) use ($boutique){
            $in  = $a->mouvements()->where('boutique_id',$boutique->id)
                ->whereIn('type',['entree','retour'])->sum('quantite');
            $out = $a->mouvements()->where('boutique_id',$boutique->id)
                ->where('type','sortie')->sum('quantite');
            $base = (int)($a->stock_initial ?? 0) + (int)$in;
            $restant = max(0, $base - (int)$out);
            return (object)[
                'article' => $a, 'base'=>$base, 'ecoule'=>$out, 'restant'=>$restant
            ];
        });

        return view('mgmt.boutiques.tabs.articles', compact('boutique','articles'));
    }

    public function tabVentes(Boutique $boutique)
    {
        $ventes = Vente::with('user')
            ->where('boutique_id',$boutique->id)
            ->latest('date')->paginate(30);
        $total = $ventes->sum('montant_ttc') ?? 0;

        return view('mgmt.boutiques.tabs.ventes', compact('boutique','ventes','total'));
    }
}
