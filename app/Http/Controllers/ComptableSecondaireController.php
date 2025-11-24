<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mouvement;
use App\Models\Vente;
use Illuminate\Support\Facades\Auth;

class ComptableSecondaireController extends Controller
{
    //
    public function index()
    {
        $user       = Auth::user();
        $boutiqueId = optional($user->employe)->boutique_id;

        abort_unless($boutiqueId, 403);

        $mouvements = Mouvement::with(['article','user','employe','boutique'])
            ->where('boutique_id', $boutiqueId)
            ->latest('date')->paginate(20);

        $ventes = Vente::with(['user','boutique'])
            ->where('boutique_id', $boutiqueId)
            ->latest('date')->paginate(20, ['*'], 'vp'); // 2e pagination

        // Petits agrégats
        $agg = [
            'mvt_entrees' => (clone $mouvements->getQuery())->whereIn('type',['entree','retour'])->sum('quantite'),
            'mvt_sorties' => (clone $mouvements->getQuery())->where('type','sortie')->sum('quantite'),
            'ventes_total'=> (clone $ventes->getQuery())->sum('montant_total'),
        ];

        return view('comptable_secondaire/suivi', compact('mouvements','ventes','agg'));
    }
}
