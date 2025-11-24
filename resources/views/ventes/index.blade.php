@extends('layouts.app_modern')

@section('title','Ventes')
@section('breadcrumb','Ventes')

@section('content')

    {{-- En-tête (écran seulement) --}}
    <div class="card-soft p-4 mb-3 no-print">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Ventes</div>
                <div class="text-muted">Liste des ventes selon vos filtres.</div>
            </div>

            {{-- Barre d’actions colorées --}}
            <div class="toolbar d-flex flex-wrap gap-2">
                {{-- Nouvelle vente (Bleue) --}}
                <a href="{{ route('ventes.create') }}" class="btn btn-blue">
                    <i class="bi bi-plus-lg me-1"></i> Nouvelle vente
                </a>

                {{-- Export PDF (Rouge) --}}
                @if(Route::has('ventes.export.pdf'))
                    <a href="{{ route('ventes.export.pdf', request()->query()) }}" class="btn btn-red">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                @else
                    <button class="btn btn-red" disabled title="Route ventes.export.pdf à créer">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </button>
                @endif

                {{-- Export Excel (Vert) --}}
                @if(Route::has('ventes.export.excel'))
                    <a href="{{ route('ventes.export.excel', request()->query()) }}" class="btn btn-green">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel
                    </a>
                @else
                    <button class="btn btn-green" disabled title="Route ventes.export.excel à créer">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel
                    </button>
                @endif

                {{-- Imprimer (Blanche) --}}
                <button type="button" class="btn btn-white" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- En-tête réservé à l’impression --}}
    <div class="only-print mb-3">
        <h2 class="fw-bold mb-0">Ventes</h2>
        <small>
            Imprimé le {{ now()->format('d/m/Y H:i') }}
            @if(request('boutique_id'))
                — Boutique :
                {{ optional($boutiques->firstWhere('id', request('boutique_id')))->nom }}
            @endif
            @if(request('user_id'))
                — Vendeur ID : {{ request('user_id') }}
            @endif
        </small>
        <hr class="mt-2 mb-0">
    </div>

    {{-- Filtres (écran seulement) --}}
    <form method="GET" action="{{ route('ventes.index') }}" class="row g-2 align-items-end mb-3 no-print">

        <div class="col-md-3">
            <label class="form-label">Boutique</label>
            <select name="boutique_id" class="form-select">
                <option value="">Toutes</option>
                @foreach($boutiques as $b)
                    <option value="{{ $b->id }}" {{ request('boutique_id') == $b->id ? 'selected' : '' }}>
                        {{ $b->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-2">
            <label class="form-label">Utilisateur (ID)</label>
            <input type="number"
                name="user_id"
                class="form-control"
                value="{{ request('user_id') }}"
                placeholder="ID user">
        </div>

        <div class="col-md-2">
            <label class="form-label">Du</label>
            <input type="date"
                name="from"
                class="form-control"
                value="{{ request('from') }}">
        </div>

        <div class="col-md-2">
            <label class="form-label">Au</label>
            <input type="date"
                name="to"
                class="form-control"
                value="{{ request('to') }}">
        </div>

        <div class="col-md-3 d-flex gap-2">
            <button type="submit" class="btn btn-blue flex-fill">
                Filtrer
            </button>

            <a href="{{ route('ventes.index') }}" class="btn btn-white flex-fill">
                Réinitialiser
            </a>
        </div>
    </form>

    {{-- Tableau des ventes (imprimable) --}}
    <div class="card-soft p-3">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width: 160px;">Date</th>
                        <th>Boutique</th>
                        <th>Vendeur</th>
                        <th class="text-end">Total TTC</th>
                        <th class="text-center">Qté vendue</th>
                        <th class="text-center no-print"># Lignes</th>
                        <th class="text-end no-print">Actions</th>
                    </tr>
                </thead>

                <tbody>
                @forelse($ventes ?? [] as $v)
                    <tr>
                        <td>
                            {{ $v->date
                                ? \Carbon\Carbon::parse($v->date)->format('d/m/Y H:i')
                                : ($v->created_at ? $v->created_at->format('d/m/Y H:i') : '') }}
                        </td>

                        <td>{{ $v->boutique ? $v->boutique->nom : '—' }}</td>
                        <td>{{ $v->user ? $v->user->name : '—' }}</td>

                        <td class="text-end fw-semibold">
                            {{ number_format($v->total_ttc ?: 0, 0, ',', ' ') }}
                        </td>

                        {{-- Quantité vendue (colonne imprimée aussi) --}}
                        <td class="text-center">
                            {{ $v->quantite_totale !== null ? $v->quantite_totale : 0 }}
                        </td>

                        {{-- # lignes : seulement à l’écran --}}
                        <td class="text-center no-print">
                            {{ $v->lignes_count ?? 0 }}
                        </td>

                        {{-- Actions : seulement à l’écran --}}
                        <td class="text-end no-print">
                            <a href="{{ route('ventes.show',$v) }}" class="btn btn-sm btn-white">
                                <i class="bi bi-eye"></i>
                            </a>

                            @if(Route::has('ventes.print'))
                                <a href="{{ route('ventes.print', $v) }}" class="btn btn-sm btn-white">
                                    <i class="bi bi-printer"></i>
                                </a>
                            @endif

                            @can('update', $v)
                                {{-- bouton modifier éventuel pour l’admin --}}
                                {{-- <a href="{{ route('ventes.edit',$v) }}" class="btn btn-sm btn-blue">
                                    <i class="bi bi-pencil"></i>
                                </a> --}}
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4">
                            Aucune vente pour ces filtres.
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>
        </div>

        {{-- Pagination si disponible --}}
        @isset($ventes)
            <div class="mt-3 no-print">
                {{ $ventes->withQueryString()->links() }}
            </div>
        @endisset
    </div>

@endsection
