{{-- resources/views/mouvements/edit.blade.php --}}
@extends('layouts.app_modern')

@section('title','Modifier un mouvement')
@section('breadcrumb','Mouvements / Modifier')

@section('content')

    {{-- En-tête --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-1">Modifier le mouvement #{{ $mouvement->id }}</h4>

                @php
                    // On prend updated_at si présent, sinon created_at
                    $lastDate = $mouvement->updated_at ?: $mouvement->created_at;
                @endphp

                <div class="text-muted small">
                    Dernière modif :
                    {{ $lastDate ? $lastDate->format('d/m/Y H:i') : '—' }}
                </div>
            </div>

            <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire de modification --}}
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

        <form action="{{ route('mouvements.update', $mouvement) }}" method="POST" class="row g-3">
            @csrf
            @method('PUT')

            {{-- Type --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Type de mouvement</label>
                <select name="type" class="form-select" required>
                    <option value="entree"  {{ old('type', $mouvement->type) === 'entree'  ? 'selected' : '' }}>Entrée</option>
                    <option value="sortie"  {{ old('type', $mouvement->type) === 'sortie'  ? 'selected' : '' }}>Sortie</option>
                    <option value="retour"  {{ old('type', $mouvement->type) === 'retour'  ? 'selected' : '' }}>Retour</option>
                </select>
            </div>

            {{-- Article --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Article</label>
                <select name="article_id" class="form-select" required>
                    <option value=""> Choisir un article </option>
                    @foreach($articles as $article)
                        <option value="{{ $article->id }}"
                            {{ (int)old('article_id', $mouvement->article_id) === $article->id ? 'selected' : '' }}>
                            {{ $article->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Quantité --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Quantité</label>
                <input type="number"
                    name="quantite"
                    class="form-control"
                    min="1"
                    value="{{ old('quantite', $mouvement->quantite) }}"
                    required>
            </div>

            {{-- Boutique --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Boutique</label>
                <select name="boutique_id" class="form-select" required>
                    <option value=""> Sélectionner </option>
                    @foreach($boutiques as $b)
                        <option value="{{ $b->id }}"
                            {{ (int)old('boutique_id', $mouvement->boutique_id) === $b->id ? 'selected' : '' }}>
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Magasin (optionnel) --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Magasin (optionnel)</label>
                <select name="magasin_id" class="form-select">
                    <option value=""> Aucun </option>
                    @foreach($magasins as $m)
                        <option value="{{ $m->id }}"
                            {{ (int)old('magasin_id', $mouvement->magasin_id) === $m->id ? 'selected' : '' }}>
                            {{ $m->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Employé lié (optionnel) --}}
            <div class="col-12 col-md-4">
                <label class="form-label">Employé (optionnel)</label>
                <select name="employe_id" class="form-select">
                    <option value=""> Aucun </option>
                    @foreach($employes as $e)
                        <option value="{{ $e->id }}"
                            {{ (int)old('employe_id', $mouvement->employe_id) === $e->id ? 'selected' : '' }}>
                            {{ $e->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Notes --}}
            <div class="col-12">
                <label class="form-label">Notes (optionnel)</label>
                <textarea name="notes"
                        class="form-control"
                        rows="2">{{ old('notes', $mouvement->notes) }}</textarea>
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                    Annuler
                </a>
                <button type="submit" class="btn btn-blue">
                    <i class="bi bi-check-lg me-1"></i> Mettre à jour
                </button>
            </div>
        </form>
    </div>

@endsection
