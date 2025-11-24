@extends('layouts.app_modern')

@section('title','Mouvements')
@section('breadcrumb','Mouvements')

@section('content')

    {{-- En-tête + barre d’actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Mouvements</div>
                <div class="text-muted">Liste des entrées/sorties selon vos filtres.</div>
            </div>

            <div class="toolbar d-flex flex-wrap gap-2">
                {{-- Nouveau mouvement : seulement si autorisé par la Policy --}}
                @can('create', \App\Models\Mouvement::class)
                    <a href="{{ route('mouvements.create') }}" class="btn btn-blue">
                        <i class="bi bi-plus-lg me-1"></i> Nouveau mouvement
                    </a>
                @else
                    <button class="btn btn-blue" disabled>
                        <i class="bi bi-plus-lg me-1"></i> Nouveau mouvement
                    </button>
                @endcan

                {{-- Export PDF (si la route existe) --}}
                @isset($__routes) @endisset
                @if (Route::has('mouvements.export.pdf'))
                    <a href="{{ route('mouvements.export.pdf', request()->query()) }}" class="btn btn-red">
                        <i class="bi bi-file-earmark-pdf me-1"></i> Export PDF
                    </a>
                @else
                    <button class="btn btn-red" disabled><i class="bi bi-file-earmark-pdf me-1"></i> Export PDF</button>
                @endif

                {{-- Export Excel --}}
                @if (Route::has('mouvements.export.excel'))
                    <a href="{{ route('mouvements.export.excel', request()->query()) }}" class="btn btn-green">
                        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel
                    </a>
                @else
                    <button class="btn btn-green" disabled><i class="bi bi-file-earmark-spreadsheet me-1"></i> Export Excel</button>
                @endif

                {{-- Imprimer --}}
                <button type="button" class="btn btn-white" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- Filtres --}}
    <form method="GET" action="{{ route('mouvements.index') }}" class="card-soft p-3 mb-3">
        <div class="row g-3 align-items-end">

            {{-- Semaine (le contrôleur lit "week") --}}
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Semaine</label>
                <input type="week" name="week" class="form-control" value="{{ request('week') }}">
            </div>

            {{-- Boutique --}}
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Boutique</label>
                <select name="boutique_id" class="form-select">
                    <option value="">Toutes</option>
                    @foreach(($boutiques ?? []) as $b)
                        <option value="{{ $b->id }}" @selected(request('boutique_id') == $b->id)>{{ $b->nom }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Employé --}}
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Employé</label>
                <select name="employe_id" class="form-select">
                    <option value="">Tous</option>
                    @foreach(($employes ?? []) as $e)
                        <option value="{{ $e->id }}" @selected(request('employe_id') == $e->id)>{{ $e->nom ?? $e->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Article --}}
            <div class="col-6 col-md-3">
                <label class="form-label small text-muted">Article</label>
                <select name="article_id" class="form-select">
                    <option value="">Tous</option>
                    @foreach(($articles ?? []) as $a)
                        <option value="{{ $a->id }}" @selected(request('article_id') == $a->id)>{{ $a->nom ?? $a->libelle ?? $a->designation ?? ('#'.$a->id) }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Type --}}
            <div class="col-6 col-md-2">
                <label class="form-label small text-muted">Type</label>
                <select name="type" class="form-select">
                    <option value="">Tous</option>
                    <option value="entree" @selected(request('type')==='entree')>Entrée</option>
                    <option value="sortie" @selected(request('type')==='sortie')>Sortie</option>
                    <option value="retour" @selected(request('type')==='retour')>Retour</option>
                </select>
            </div>

            {{-- Actions filtres --}}
            <div class="col-12 col-md-4 d-flex gap-2">
                <button class="btn btn-white flex-grow-1" type="submit">
                    <i class="bi bi-funnel me-1"></i> Filtrer
                </button>
                <a href="{{ route('mouvements.index') }}" class="btn btn-blue flex-grow-1">
                    <i class="bi bi-arrow-repeat me-1"></i> Réinitialiser
                </a>
            </div>
        </div>
    </form>

    {{-- Tableau --}}
    <div class="card-soft p-3">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle">
                <thead>
                    <tr>
                        <th style="width:160px;">Date</th>
                        <th>Type</th>
                        <th>Article</th>
                        <th>Employé</th>
                        <th>Boutique</th>
                        <th class="text-end">Quantité</th>
                        <th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse(($mouvements ?? []) as $m)
                    <tr>
                        <td>
                            @php
                                $d = $m->date ?? $m->created_at;
                                try {
                                    $formatted = \Carbon\Carbon::parse($d)->format('d/m/Y H:i');
                                } catch (\Throwable $th) {
                                    $formatted = (string) $d;
                                }
                            @endphp
                            {{ $formatted }}
                        </td>

                        {{-- Badge Type --}}
                        <td>
                            @php $isEntree = strtolower($m->type ?? '') !== 'sortie'; @endphp
                            <span class="badge {{ $isEntree ? 'bg-success-subtle text-success' : 'bg-danger-subtle text-danger' }}"
                                style="border-radius:10px; padding:.35rem .6rem;">
                                {{ ucfirst($m->type) }}
                            </span>
                        </td>

                        <td>{{ optional($m->article)->nom ?? optional($m->article)->libelle ?? optional($m->article)->designation ?? '—' }}</td>
                        <td>{{ optional($m->employe)->nom ?? optional($m->user)->name ?? '—' }}</td>
                        <td>{{ optional($m->boutique)->nom ?? '—' }}</td>
                        <td class="text-end fw-semibold">{{ number_format((int)($m->quantite ?? 0), 0, ',', ' ') }}</td>

                        <td class="text-end">
                            @can('update', $m)
                                <a href="{{ route('mouvements.edit',$m) }}" class="btn btn-sm btn-white">
                                    <i class="bi bi-pencil"></i>
                                </a>
                            @endcan

                            @can('delete', $m)
                                <form action="{{ route('mouvements.destroy',$m) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer ce mouvement ?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btn-sm btn-white"><i class="bi bi-trash"></i></button>
                                </form>
                            @endcan
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center cell-muted py-4">Aucun mouvement pour ces filtres.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @isset($mouvements)
            <div class="mt-3">
                {{ $mouvements->withQueryString()->links() }}
            </div>
        @endisset
    </div>

@endsection
