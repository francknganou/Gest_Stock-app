@extends('layouts.app_modern')

@section('title','Modifier un inventaire')
@section('breadcrumb','Inventaires / Modifier')

@section('content')

<div class="card-soft p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1">
                Modifier l’inventaire
                @if($inventaire->date)
                    du {{ \Carbon\Carbon::parse($inventaire->date)->format('d/m/Y') }}
                @endif
            </h4>
            <div class="text-muted small">
                Saisi par : {{ optional($inventaire->user)->name ?? '-' }}
            </div>
        </div>

        <a href="{{ route('inventaires.index') }}" class="btn btn-white">
            <i class="bi bi-arrow-left me-1"></i> Retour
        </a>
    </div>
</div>

<div class="card-soft p-4">
    @if ($errors->any())
        <div class="alert alert-danger small">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('inventaires.update', $inventaire) }}" class="row g-3">
        @csrf
        @method('PUT')

        {{-- Identification --}}
        <div class="col-12">
            <h6 class="mb-2">Identification de l’article</h6>
        </div>

        <div class="col-md-6">
            <label class="form-label">Article</label>
            <select name="article_id" class="form-select" required>
                <option value="">— Sélectionner —</option>
                @foreach($articles as $art)
                    <option value="{{ $art->id }}"
                        @if(old('article_id', $inventaire->article_id) == $art->id) selected @endif>
                        {{ $art->nom }} ({{ $art->reference }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <label class="form-label">Date d’inventaire</label>
            @php
                $dateInv = $inventaire->date
                    ? \Carbon\Carbon::parse($inventaire->date)->format('Y-m-d')
                    : null;
            @endphp
            <input type="date" name="date"
                value="{{ old('date', $dateInv) }}"
                class="form-control" required>
        </div>

        <div class="col-md-3">
            <label class="form-label">Code de référence (optionnel)</label>
            <input type="text" name="reference_code"
                value="{{ old('reference_code', $inventaire->reference_code) }}"
                class="form-control">
        </div>

        {{-- Quantité --}}
        <div class="col-12 mt-3">
            <h6 class="mb-2">Quantité</h6>
        </div>

        <div class="col-md-6">
            <label class="form-label">Quantité en stock</label>
            <input type="number" name="quantite_stock"
                value="{{ old('quantite_stock', $inventaire->quantite_stock) }}" min="0"
                class="form-control" required>
        </div>

        <div class="col-md-6">
            <label class="form-label">Quantité commandée</label>
            <input type="number" name="quantite_commandee"
                value="{{ old('quantite_commandee', $inventaire->quantite_commandee) }}" min="0"
                class="form-control">
        </div>

        {{-- Valeur --}}
        <div class="col-12 mt-3">
            <h6 class="mb-2">Valeur</h6>
        </div>

        <div class="col-md-6">
            <label class="form-label">Prix unitaire</label>
            <input type="number" step="0.01" name="prix_unitaire"
                value="{{ old('prix_unitaire', $inventaire->prix_unitaire) }}"
                class="form-control">
        </div>

        <div class="col-md-6">
            <label class="form-label">Valeur totale (optionnel)</label>
            <input type="number" step="0.01" name="valeur_totale"
                value="{{ old('valeur_totale', $inventaire->valeur_totale) }}"
                class="form-control">
        </div>

        {{-- Catégorie / emplacement --}}
        <div class="col-12 mt-3">
            <h6 class="mb-2">Catégorie & emplacement</h6>
        </div>

        <div class="col-md-6">
            <label class="form-label">Catégorie</label>
            <select name="categorie_id" class="form-select">
                <option value="">— Non défini —</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}"
                        @if(old('categorie_id', $inventaire->categorie_id) == $c->id) selected @endif>
                        {{ $c->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6">
            <label class="form-label">Emplacement (rayon, étagère...)</label>
            <input type="text" name="emplacement"
                value="{{ old('emplacement', $inventaire->emplacement) }}"
                class="form-control">
        </div>

        {{-- État --}}
        <div class="col-12 mt-3">
            <h6 class="mb-2">État des articles</h6>
        </div>

        <div class="col-md-6">
            <label class="form-label">Condition</label>
            @php $etatOld = old('etat', $inventaire->etat); @endphp
            <select name="etat" class="form-select" required>
                <option value="neuf"      @if($etatOld === 'neuf') selected @endif>Neuf</option>
                <option value="usage"     @if($etatOld === 'usage') selected @endif>Usagé</option>
                <option value="endommage" @if($etatOld === 'endommage') selected @endif>Endommagé</option>
            </select>
        </div>

        {{-- Historique & propriétaire --}}
        <div class="col-12 mt-3">
            <h6 class="mb-2">Historique & propriétaire</h6>
        </div>

        <div class="col-md-4">
            <label class="form-label">Date d’acquisition</label>
            @php
                $dateAcq = $inventaire->date_acquisition
                    ? \Carbon\Carbon::parse($inventaire->date_acquisition)->format('Y-m-d')
                    : null;
            @endphp
            <input type="date" name="date_acquisition"
                value="{{ old('date_acquisition', $dateAcq) }}"
                class="form-control">
        </div>

        <div class="col-md-4">
            <label class="form-label">Boutique</label>
            <select name="boutique_id" class="form-select">
                <option value="">— Aucune —</option>
                @foreach($boutiques as $b)
                    <option value="{{ $b->id }}"
                        @if(old('boutique_id', $inventaire->boutique_id) == $b->id) selected @endif>
                        {{ $b->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-4">
            <label class="form-label">Magasin</label>
            <select name="magasin_id" class="form-select">
                <option value="">— Aucun —</option>
                @foreach($magasins as $m)
                    <option value="{{ $m->id }}"
                        @if(old('magasin_id', $inventaire->magasin_id) == $m->id) selected @endif>
                        {{ $m->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-6 mt-2">
            <label class="form-label">Propriétaire</label>
            <input type="text" name="proprietaire"
                value="{{ old('proprietaire', $inventaire->proprietaire) }}"
                class="form-control">
        </div>

        <div class="col-12 mt-3">
            <label class="form-label">Commentaire (optionnel)</label>
            <textarea name="commentaire" rows="2"
                class="form-control">{{ old('commentaire', $inventaire->commentaire) }}</textarea>
        </div>

        <div class="col-12 d-flex justify-content-end gap-2 mt-3">
            <a href="{{ route('inventaires.show', $inventaire) }}" class="btn btn-white">Annuler</a>
            <button type="submit" class="btn btn-blue">
                <i class="bi bi-check2 me-1"></i> Mettre à jour
            </button>
        </div>
    </form>
</div>

@endsection
