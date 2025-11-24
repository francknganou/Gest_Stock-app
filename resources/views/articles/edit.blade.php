{{-- resources/views/articles/edit.blade.php
    Formulaire de modification d’un article
--}}

@extends('layouts.app_modern')

@php
    /** @var \App\Models\Article $article */
    $isEdit = isset($article);
@endphp

@section('title', $isEdit ? 'Modifier un article' : 'Nouvel article')
@section('breadcrumb', $isEdit ? 'Articles / Modifier' : 'Articles / Nouveau')

@section('content')

    {{-- En-tête --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-1">
                    {{ $isEdit ? 'Modifier : '.$article->nom : 'Nouvel article' }}
                </h4>
                @if($isEdit)
                    <div class="text-muted small">
                        Dernière mise à jour :
                        @if($article->updated_at)
                            {{ $article->updated_at->format('d/m/Y H:i') }}
                        @elseif($article->created_at)
                            {{ $article->created_at->format('d/m/Y H:i') }}
                        @endif
                    </div>
                @else
                    <div class="text-muted small">
                        Ajoute un nouvel article au catalogue.
                    </div>
                @endif
            </div>

            <a href="{{ route('articles.index') }}" class="btn btn-white">
                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
            </a>
        </div>
    </div>

    {{-- Carte formulaire --}}
    <div class="card-soft p-4">

        {{-- erreurs --}}
        @if ($errors->any())
            <div class="alert alert-danger small mb-4">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form
            action="{{ $isEdit ? route('articles.update', $article) : route('articles.store') }}"
            method="POST"
            class="row g-3"
        >
            @csrf
            @if($isEdit)
                @method('PUT')
            @endif

            <div class="col-12 col-md-4">
                <label class="form-label">Nom</label>
                <input type="text"
                    name="nom"
                    class="form-control"
                    value="{{ old('nom', $article->nom ?? '') }}"
                    required>
            </div>

            <div class="col-12 col-md-3">
                <label class="form-label">Stock initial</label>
                <input type="number"
                    name="stock_initial"
                    class="form-control"
                    value="{{ old('stock_initial', $article->stock_initial ?? 0) }}"
                    min="0">
            </div>

            <div class="col-12 col-md-5">
                <label class="form-label">Référence</label>
                <input type="text"
                    name="reference"
                    class="form-control"
                    value="{{ old('reference', $article->reference ?? '') }}"
                    placeholder="Ex : ART-XXXXXX">
            </div>

            {{-- si tu as d’autres champs (catégorie, prix, etc.) tu peux les rajouter ici
            <div class="col-12 col-md-4">
                ...
            </div>
            --}}

            <div class="col-12 d-flex gap-2 mt-3">
                <a href="{{ route('articles.index') }}" class="btn btn-white">
                    Annuler
                </a>

                <button type="submit" class="btn btn-blue">
                    {{ $isEdit ? 'Mettre à jour' : 'Enregistrer' }}
                </button>
            </div>
        </form>
    </div>
@endsection
