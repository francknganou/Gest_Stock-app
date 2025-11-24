@extends('layouts.app_modern')

@section('title','Boutiques')
@section('breadcrumb','Boutiques')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Boutiques</div>
                <div class="text-muted">Gestion des points de vente.</div>
            </div>

            <div class="toolbar d-flex flex-wrap gap-2">
                @if(Route::has('boutiques.create'))
                <a href="{{ route('boutiques.create') }}" class="btn btn-blue">
                    <i class="bi bi-plus-lg me-1"></i> Nouvelle boutique
                </a>
                @endif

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
                    <th style="width:90px;">ID</th>
                    <th>Nom</th>
                    <th style="width:180px;">Créé le</th>
                    <th class="text-end" style="width:140px;">Actions</th>
                </tr>
                </thead>
                <tbody>
                @forelse(($boutiques ?? []) as $b)
                    <tr>
                        <td class="text-muted">#{{ $b->id }}</td>
                        <td class="fw-semibold">{{ $b->nom }}</td>
                        <td>{{ optional($b->created_at)->format('d/m/Y H:i') }}</td>
                        <td class="text-end">
                            @if(Route::has('boutiques.edit'))
                            <a href="{{ route('boutiques.edit',$b) }}" class="btn btn-sm btn-white me-1">
                                <i class="bi bi-pencil"></i>
                            </a>
                            @endif

                            @if(Route::has('boutiques.destroy'))
                            <form action="{{ route('boutiques.destroy',$b) }}" method="POST" class="d-inline"
                                    onsubmit="return confirm('Supprimer cette boutique ?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-white">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center cell-muted py-4">Aucune boutique enregistrée.</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination si dispo --}}
        @isset($boutiques)
        <div class="mt-3">
            {{ $boutiques->withQueryString()->links() }}
        </div>
        @endisset
    </div>

@endsection
