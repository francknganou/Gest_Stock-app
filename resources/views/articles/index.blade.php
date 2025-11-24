@extends('layouts.app_modern')

@section('title','Articles')
@section('breadcrumb','Articles')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Articles</div>
                <div class="text-muted">Catalogue produits et stocks initiaux.</div>
            </div>

            <div class="toolbar d-flex flex-wrap gap-2">
                @if(Route::has('articles.create'))
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('articles.create') }}" class="btn btn-blue">
                                <i class="bi bi-plus-lg me-1"></i> Nouvel article
                            </a>
                        @endif
                    @endauth
                @endif
                <button type="button" class="btn btn-white" onclick="window.print()">
                <i class="bi bi-printer me-1"></i> Imprimer
                </button>
            </div>
        </div>
    </div>

    {{-- (Optionnel) Filtres rapides par texte --}}
    <form method="GET" action="{{ route('articles.index') }}" class="card-soft p-3 mb-3">
        <div class="row g-2 align-items-end">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted">Recherche</label>
                <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Référence ou nom…">
            </div>
            <div class="col-12 col-md-3 d-flex gap-2">
                <button class="btn btn-white flex-grow-1" type="submit"><i class="bi bi-search me-1"></i> Filtrer</button>
                <a href="{{ route('articles.index') }}" class="btn btn-blue flex-grow-1"><i class="bi bi-arrow-repeat me-1"></i> Réinitialiser</a>
            </div>
        </div>
    </form>

    {{-- Tableau --}}
    @php
        $limitDate = now()->subMonths(10);

        // Récupérer la vraie collection d'articles, même si $articles est un paginator
        if ($articles instanceof \Illuminate\Contracts\Pagination\Paginator) {
            $articlesCollection = $articles->getCollection();
        } else {
            $articlesCollection = collect($articles ?? []);
        }
        $oldArticles = $articlesCollection->filter(function($a) use ($limitDate) {
            return $a->created_at
                && $a->created_at <= $limitDate
                && ($a->stock_initial ?? 0) > 0;
        });
    @endphp

    @if($oldArticles->isNotEmpty())
        <div class="alert alert-warning d-flex justify-content-between align-items-center mb-3">
            <div>
                Certains articles sont en stock depuis plus de 10 mois sans écoulement rapide.
                Pense à les passer en <strong>promotion / solde</strong>.
            </div>
            <span class="badge bg-warning text-dark">
                {{ $oldArticles->count() }} article(s) concerné(s)
            </span>
        </div>
    @endif

    <div class="card-soft p-3">
        <div class="table-responsive">
        <table class="table table-modern table-hover align-middle">
            <thead>
                <tr>
                    <th style="width:170px;">Référence</th>
                    <th>Nom</th>
                    <th class="text-end" style="width:140px;">Stock initial</th>
                    <th style="width:170px;">Créé le</th>
                    <th class="text-end" style="width:140px;">Actions</th>
                </tr>
            </thead>
            <tbody>
            @php
                $limitDate = now()->subMonths(10);
            @endphp
            @forelse(($articles ?? []) as $a)
                @php
                    $isOld = $a->created_at
                        && $a->created_at <= $limitDate
                        && ($a->stock_initial ?? 0) > 0;
                @endphp
                <tr @class(['table-warning' => $isOld])>
                    <td class="text-muted">{{ $a->reference }}</td>
                    <td class="fw-semibold">{{ $a->nom ?? $a->libelle }}</td>
                    <td class="text-end">{{ number_format($a->stock_initial ?? 0, 0, ',', ' ') }}</td>
                    <td>{{ optional($a->created_at)->format('d/m/Y H:i') }}</td>
                    <td class="text-end">
                        @if(Route::has('articles.edit'))
                        <a href="{{ route('articles.edit',$a) }}" class="btn btn-sm btn-white me-1">
                            <i class="bi bi-pencil"></i>
                        </a>
                        @endif
                        @if(Route::has('articles.destroy'))
                        <form action="{{ route('articles.destroy',$a) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Supprimer cet article ?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-white"><i class="bi bi-trash"></i></button>
                        </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center cell-muted py-4">Aucun article trouvé.</td>
                </tr>
            @endforelse
            </tbody>
        </table>
        </div>

        @isset($articles)
        <div class="mt-3">
            {{ $articles->withQueryString()->links() }}
        </div>
        @endisset
    </div>
@endsection
