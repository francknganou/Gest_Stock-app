@extends('layouts.app_modern')

@section('title','Magasins')
@section('breadcrumb','Magasins')

@section('content')

    {{-- En-tête + barre d’actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Magasins</div>
                <div class="text-muted">Gestion des magasins et emplacements de stock.</div>
            </div>

            <div class="toolbar d-flex flex-wrap gap-2">
                {{-- Nouveau magasin (Bleu) --}}
                @if(Route::has('magasins.create'))
                <a href="{{ route('magasins.create') }}" class="btn btn-blue">
                    <i class="bi bi-plus-lg me-1"></i> Nouveau magasin
                </a>
                @endif

                {{-- Imprimer (Blanc) --}}
                <button type="button" class="btn btn-white" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- Tableau --}}
    <div class="card-soft p-3">
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle">
                <thead>
                <tr>
                    <th>Nom</th>
                    <th>Localisation</th>
                    <th>Propriétaire</th>
                    <th style="width:170px;">Créé le</th>
                    <th class="text-end" style="width:140px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse(($magasins ?? []) as $g)
                    <tr>
                        <td class="fw-semibold">{{ $g->nom }}</td>
                        <td>{{ $g->localisation ?? '—' }}</td>
                        <td>{{ optional($g->proprietaire)->name ?? optional($g->user)->name ?? 'Admin' }}</td>
                        <td>{{ optional($g->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            @if(Route::has('magasins.edit'))
                            <a href="{{ route('magasins.edit',$g) }}" class="btn btn-sm btn-white me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif
                            @if(Route::has('magasins.destroy'))
                            <form action="{{ route('magasins.destroy',$g) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer ce magasin ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-white"><i class="bi bi-trash"></i></button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center cell-muted py-4">Aucun magasin enregistré.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination (si présente) --}}
        @isset($magasins)
        <div class="mt-3">
            {{ $magasins->withQueryString()->links() }}
        </div>
        @endisset
    </div>

@endsection
