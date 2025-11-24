<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Notification;
use Carbon\Carbon;
use App\Models\Article;
use Illuminate\Validation\Rule;
use App\Models\Categorie;

class ArticleController extends Controller
{
    //
    public function index()
    {
        // Vérifier les articles vieux de plus de 10 mois
        $limitDate = Carbon::now()->subMonths(10);

        $articlesOld = Article::whereDate('created_at', '<=', $limitDate)
            ->where('stock_initial', '>', 0)
            ->get();

        if ($articlesOld->isNotEmpty()) {
            foreach ($articlesOld as $art) {
                Notification::firstOrCreate(
                    [
                        'user_id' => auth()->id(),
                        'titre'   => "Article ancien : {$art->nom}",
                    ],
                    [
                        'type'    => 'warning',
                        'message' => "L’article « {$art->nom} » (réf. {$art->reference}) est en stock depuis plus de 10 mois. Il devrait être mis en solde.",
                    ]
                );
            }
        }
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
        $articles = Article::orderBy('nom')->paginate(15);
        return view('articles.index', compact('articles'));
    }

    public function create() 
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
        $categories = Categorie::orderBy('nom')->get();
        return view('articles.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'            => ['required','string','max:255','unique:articles,nom'],
            'stock_initial'  => ['required','integer','min:0'],
            // 'reference'    => ['nullable','string','max:100','unique:articles,reference'], // si tu veux saisir à la main
            'reference'=>['required','string','max:50','unique:articles,reference'],
            'nom'=>['required','string','max:150'],
            'categorie_id'=>['nullable','exists:categories,id'],
            'stock'=>['nullable','integer','min:0'],
            'description'=>['nullable','string'],
        ]);

        Article::create($data); // la reference est auto-générée si absente
        return redirect()->route('articles.index')->with('success', 'Article créé.');
    }

    public function edit(Article $article)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
        $data = $request->validate([
            'nom'            => ['required','string','max:255', Rule::unique('articles','nom')->ignore($article->id)],
            'stock_initial'  => ['required','integer','min:0'],
            // 'reference'    => ['nullable','string','max:100', Rule::unique('articles','reference')->ignore($article->id)],
        ]);

        $article->update($data);
        return redirect()->route('articles.index')->with('success', 'Article mis à jour.');
    }

    public function destroy(Article $article)
    {
        abort_unless(auth()->check() && auth()->user()->role === 'admin', 403);
        $article->delete();
        return redirect()->route('articles.index')->with('success', 'Article supprimé.');
    }
}
