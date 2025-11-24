<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ComptablePilotageController extends Controller
{
    //
    public function index()
    {
        // Agrégats par boutique
        $rows = DB::table('boutiques as b')
            ->leftJoin('mouvements as m','m.boutique_id','=','b.id')
            ->leftJoin('ventes as v','v.boutique_id','=','b.id')
            ->groupBy('b.id','b.nom')
            ->selectRaw('b.id, b.nom,
                SUM(CASE WHEN m.type IN ("entree","retour") THEN m.quantite ELSE 0 END) as q_entrees,
                SUM(CASE WHEN m.type="sortie" THEN m.quantite ELSE 0 END) as q_sorties,
                SUM(COALESCE(v.montant_total,0)) as ventes_total')
            ->orderBy('b.nom')
            ->get();

        return view('comptable/pilotage', compact('rows'));
    }
}
