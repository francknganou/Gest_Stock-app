<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Magasin;
use App\Models\Article;
use App\Models\Mouvement;

class StocksController extends Controller
{
    //
    public function index()
    {
        // Page d’accueil “Stocks” (comptable)
        $magasins = Magasin::orderBy('nom')->get(['id','nom']);
        return view('stocks.index', compact('magasins'));
    }

    public function create()
    {
        // Formulaire : enregistrer un nouveau stock & l’assigner à un magasin
        $magasins = Magasin::orderBy('nom')->get(['id','nom']);
        $articles = Article::orderBy('nom')->get(['id','nom']);
        return view('stocks.create', compact('magasins','articles'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'magasin_id' => 'required|exists:magasins,id',
            'article_id' => 'required|exists:articles,id',
            'quantite'   => 'required|integer|min:1',
            'notes'      => 'nullable|string'
        ]);

        $payload = [
            'type'       => 'entree',
            'magasin_id' => $data['magasin_id'],
            'article_id' => $data['article_id'],
            'quantite'   => $data['quantite'],
            'user_id'    => auth()->id(),
        ];
        if (Schema::hasColumn('mouvements','notes')) $payload['notes'] = $data['notes'] ?? null;
        if (Schema::hasColumn('mouvements','date'))  $payload['date']  = now();

        Mouvement::create($payload);

        return redirect()->route('stocks.index')->with('success','Stock enregistré.');
    }

    // AJAX : limiter les articles affichés lors d’un mouvement à ceux du magasin
    public function articlesByMagasin(Magasin $magasin)
    {
        $articleIds = Mouvement::where('magasin_id',$magasin->id)->pluck('article_id')->unique()->values();
        $articles   = Article::whereIn('id',$articleIds)->orderBy('nom')->get(['id','nom']);
        return response()->json($articles);
    }
}
