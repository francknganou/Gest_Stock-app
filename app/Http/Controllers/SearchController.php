<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Article;
use App\Models\Vente;
use App\Models\Employe;
use App\Models\Boutique;

class SearchController extends Controller
{
    //
    // Page complète de résultats (quand on valide le formulaire Enter)
    public function index(Request $request)
    {
        $q = trim($request->get('q', ''));

        $articles = $ventes = $employes = $boutiques = collect();

        if ($q !== '') {
            $articles = Article::where('nom', 'like', "%{$q}%")
                ->orWhere('reference', 'like', "%{$q}%")
                ->limit(10)->get();

            $ventes = Vente::with('boutique','user')
                ->where('id', $q)
                ->orWhereHas('boutique', fn($qq)=>$qq->where('nom','like',"%{$q}%"))
                ->limit(10)->get();

            $employes = Employe::where('nom','like',"%{$q}%")
                ->limit(10)->get();

            $boutiques = Boutique::where('nom','like',"%{$q}%")
                ->limit(10)->get();
        }

        return view('search.index', compact('q','articles','ventes','employes','boutiques'));
    }

    // Réponse JSON pour le menu déroulant
    public function json(Request $request)
    {
        $q = trim($request->get('q', ''));
        if ($q === '') {
            return response()->json([]);
        }

        $results = [];

        // Articles
        $articles = Article::where('nom', 'like', "%{$q}%")
            ->orWhere('reference', 'like', "%{$q}%")
            ->limit(5)->get();
        foreach ($articles as $a) {
            $results[] = [
                'type' => 'Article',
                'label' => $a->nom.' ('.$a->reference.')',
                'url' => route('articles.index', ['search' => $a->nom]),
            ];
        }

        // Ventes par id
        $ventes = Vente::with('boutique')
            ->where('id', $q)
            ->limit(3)->get();
        foreach ($ventes as $v) {
            $results[] = [
                'type' => 'Vente',
                'label' => 'Vente #'.$v->id.' - '.$v->boutique->nom,
                'url' => route('ventes.show',$v),
            ];
        }

        // Employés
        $employes = Employe::where('nom','like',"%{$q}%")->limit(5)->get();
        foreach ($employes as $e) {
            $results[] = [
                'type' => 'Employé',
                'label' => $e->nom,
                'url' => route('employes.index', ['search' => $e->nom]),
            ];
        }

        return response()->json($results);
    }
}
