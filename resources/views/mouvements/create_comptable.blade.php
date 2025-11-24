@extends('layouts.app_modern')
@section('title','Mouvements')
@section('breadcrumb','Mouvements / Nouveau')

@section('content')
<div class="max-w-2xl mx-auto space-y-4">
    <h2 class="text-xl font-semibold">Créer un mouvement (Comptable)</h2>

    <form action="{{ route('comptable.mouvements.store') }}" method="POST" class="space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium">Type</label>
            <select name="type" class="w-full border rounded p-2" required>
                <option value="entree">Entrée</option>
                <option value="sortie">Sortie</option>
                <option value="retour">Retour</option>
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Article</label>
            <select name="article_id" class="w-full border rounded p-2" required>
                @foreach($articles as $article)
                @php
                    $label = $article->designation ?? $article->nom ?? $article->name ?? $article->libelle ?? ('Article #'.$article->id);
                @endphp
                <option value="{{ $article->id }}">{{ $label }}</option>
                @endforeach
            </select>
        </div>

        <div>
            <label class="block text-sm font-medium">Quantité</label>
            <input type="number" name="quantite" min="1" class="w-full border rounded p-2" required>
        </div>

        <div>
            <label class="block text-sm font-medium">Magasin concerné (obligatoire)</label>
            <select name="magasin_id" class="w-full border rounded p-2" required>
                @foreach($magasins as $magasin)
                <option value="{{ $magasin->id }}">{{ $magasin->nom }}</option>
                @endforeach
            </select>
        </div>

        {{-- requis par ton schéma actuel (boutique_id NOT NULL) --}}
        <div>
            <label class="block text-sm font-medium">Boutique (technique)</label>
            <select name="boutique_id" class="w-full border rounded p-2" required>
                @foreach($boutiques as $boutique)
                <option value="{{ $boutique->id }}">{{ $boutique->nom }}</option>
                @endforeach
            </select>
            <p class="text-xs text-slate-500 mt-1">Note : pour l’instant la colonne <code>boutique_id</code> est obligatoire dans la base. On pourra la rendre optionnelle si tu veux que la comptable ne gère que des mouvements “magasin pur”.</p>
        </div>

        <div>
            <label class="block text-sm font-medium">Date (optionnel)</label>
            <input type="date" name="date" class="w-full border rounded p-2">
        </div>

        <div>
            <label class="block text-sm font-medium">Notes (optionnel)</label>
            <textarea name="notes" rows="3" class="w-full border rounded p-2"></textarea>
        </div>

        <div class="flex gap-2">
            <button class="px-4 py-2 bg-emerald-600 text-white rounded">Enregistrer</button>
            <button type="button" onclick="history.back()" class="px-4 py-2 border rounded">Annuler</button>
        </div>
    </form>
</div>
@endsection
