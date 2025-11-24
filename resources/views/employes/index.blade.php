@extends('layouts.app_modern')

@section('title','Employés')
@section('breadcrumb','Employés')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
        <div>
            <div class="section-title mb-1">Employés</div>
            <div class="text-muted">Gestion du personnel et rattachement aux boutiques.</div>
        </div>

        <div class="toolbar d-flex flex-wrap gap-2">
            @if(Route::has('employes.create'))
            <a href="{{ route('employes.create') }}" class="btn btn-blue">
                <i class="bi bi-plus-lg me-1"></i> Nouvel employé
            </a>
            @endif
            <button type="button" class="btn btn-white" onclick="window.print()">
            <i class="bi bi-printer me-1"></i> Imprimer
            </button>
        </div>
        </div>
    </div>

    {{-- (Optionnel) Filtres --}}
    <form method="GET" action="{{ route('employes.index') }}" class="card-soft p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted">Recherche</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Nom, boutique…">
            </div>
            <div class="col-12 col-md-3">
                <label class="form-label small text-muted">Boutique</label>
                <select name="boutique_id" class="form-select">
                <option value="">Toutes</option>
                @foreach(($boutiques ?? []) as $b)
                    <option value="{{ $b->id }}" @selected(request('boutique_id')==$b->id)>{{ $b->nom }}</option>
                @endforeach
                </select>
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-white flex-grow-1" type="submit"><i class="bi bi-funnel me-1"></i> Filtrer</button>
                <a href="{{ route('employes.index') }}" class="btn btn-blue flex-grow-1"><i class="bi bi-arrow-repeat me-1"></i> Réinitialiser</a>
            </div>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="card-soft p-3">
        <div class="table-responsive">
        <table class="table table-modern table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:90px;">ID</th>
                    <th>Nom</th>
                    <th>Boutique</th>
                    <th style="width:170px;">Créé le</th>
                    <th class="text-end" style="width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse(($employes ?? []) as $e)
                <tr>
                <td class="text-muted">#{{ $e->id }}</td>
                    <td class="fw-semibold">{{ $e->nom ?? $e->name }}</td>
                    <td>{{ optional($e->boutique)->nom ?? '—' }}</td>
                    <td>{{ optional($e->created_at)->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        @if(Route::has('employes.edit'))
                        <a href="{{ route('employes.edit',$e) }}" class="btn btn-sm btn-white me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                        @if(Route::has('employes.destroy'))
                        <form action="{{ route('employes.destroy',$e) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Supprimer cet employé ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-white"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center cell-muted py-4">Aucun employé enregistré.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @isset($employes)
        <div class="mt-3">
            {{ $employes->withQueryString()->links() }}
        </div>
        @endisset
    </div>
@endsection
