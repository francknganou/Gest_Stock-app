@extends('layouts.app_modern')

@section('title', 'Nouvel article')
@section('breadcrumb', 'Articles / Créer')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <div class="section-title mb-1">Nouvel article</div>
            <div class="text-muted">Renseignez les informations produit.</div>
        </div>

        <div class="toolbar d-flex gap-2">
            <a href="{{ route('articles.index') }}" class="btn btn-white">
            <i class="bi bi-arrow-left me-1"></i> Annuler
            </a>
            <button type="submit" form="form-article-create" class="btn btn-blue">
            <i class="bi bi-check2-circle me-1"></i> Enregistrer
            </button>
        </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <form id="form-article-create"
            action="{{ route('articles.store') }}"
            method="POST"
            class="card-soft p-4">
        @csrf

        @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="fw-semibold mb-1">Veuillez corriger :</div>
            <ul class="m-0 ps-3">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="nom" class="form-control"
                    value="{{ old('nom') }}" required autofocus>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label">Référence <span class="text-danger">*</span></label>
                <input type="text" name="reference" class="form-control"
                    value="{{ old('reference') }}" placeholder="ART-XXXX" required>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label">Catégorie</label>
                <select name="categorie_id" class="form-select">
                    <option value=""> Aucune / Non classé </option>
                        @foreach(($categories ?? []) as $cat)
                    <option value="{{ $cat->id }}" @selected(old('categorie_id')==$cat->id)>
                    {{ $cat->nom }}
                    </option>
                @endforeach
                </select>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label">Stock initial <span class="text-danger">*</span></label>
                <input type="number" name="stock_initial" min="0" step="1"
                    class="form-control" value="{{ old('stock_initial', 0) }}" required>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label">Stock courant (optionnel)</label>
                <input type="number" name="stock" min="0" step="1"
                    class="form-control" value="{{ old('stock') }}" placeholder="laisser vide = stock initial">
            </div>

            <div class="col-12">
                <label class="form-label">Description (optionnel)</label>
                <textarea name="description" rows="3" class="form-control"
                placeholder="Notes, caractéristiques…">{{ old('description') }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('articles.index') }}" class="btn btn-white">Annuler</a>
            <button type="submit" class="btn btn-blue">Enregistrer</button>
        </div>
    </form>
@endsection
