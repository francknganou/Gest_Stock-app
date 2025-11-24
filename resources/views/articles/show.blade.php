@extends('layouts.app_modern')
@section('title','Détail article')
@section('breadcrumb','Articles / Détail')

@section('content')
<div class="card-soft p-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="m-0">{{ $article->nom }}</h5>
        <div class="d-flex gap-2">
            <a href="{{ route('articles.edit',$article) }}" class="btn btn-outline-primary">
                <i class="bi bi-pencil me-1"></i> Modifier
            </a>
            <a href="{{ route('articles.index') }}" class="btn btn-outline-secondary">Retour</a>
        </div>
    </div>

    <div class="row g-3">
        <div class="col-md-4">
            <div class="card-soft p-3">
                <div class="text-muted small mb-1">Référence</div>
                <div class="fw-semibold">{{ $article->reference }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-soft p-3">
                <div class="text-muted small mb-1">Catégorie</div>
                <div class="fw-semibold">{{ $article->categorie?->nom ?? '—' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-soft p-3">
                <div class="text-muted small mb-1">Stock</div>
                <div class="fw-semibold">{{ $article->stock ?? 0 }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
