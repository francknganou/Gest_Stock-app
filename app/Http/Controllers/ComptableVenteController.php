<?php

namespace App\Http\Controllers;

use App\Models\Vente;
use App\Models\Boutique;
use App\Models\User;
use Illuminate\Http\Request;

class ComptableVenteController extends Controller
{
    //
    public function index(Request $request) {
        // middleware role:comptable déjà mis dans routes
        $q = Vente::with(['boutique','user','lignes.article'])->orderByDesc('date');

        if ($b = $request->query('boutique_id')) $q->where('boutique_id',$b);
        if ($u = $request->query('user_id'))     $q->where('user_id',$u);
        if ($from = $request->query('from'))     $q->whereDate('date','>=',$from);
        if ($to = $request->query('to'))         $q->whereDate('date','<=',$to);

        $ventes = $q->paginate(20)->withQueryString();
        $boutiques = Boutique::orderBy('nom')->get(['id','nom']);
        $users = User::orderBy('name')->get(['id','name','role']);

        // Agrégats simples
        $total = $ventes->sum('total_ttc');
        $quantites = $ventes->pluck('lignes')->flatten()->sum('quantite');

        return view('comptable.ventes.index', compact('ventes','boutiques','users','total','quantites'));
    }
}
