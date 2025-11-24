@extends('layouts.app_modern')
@section('title','Gestion Boutiques • '.$boutique->nom.' • Mouvements')
@section('breadcrumb','Gestion Boutiques')

@section('content')
<div class="row g-3">
    {{-- sous-sidebar (rappel boutique + onglets) --}}
    <div class="col-12 col-lg-3">
        <div class="card-soft p-3 h-100">
            <div class="fw-semibold mb-2">{{ $boutique->nom }}</div>
            <div class="list-group small mb-3">
                <a class="list-group-item list-group-item-action active" href="{{ route('mgmt.boutiques.tab.mouvements',$boutique) }}">
                    <i class="bi bi-arrow-left-right me-1"></i> Mouvements
                </a>
                <a class="list-group-item list-group-item-action" href="{{ route('mgmt.boutiques.tab.articles',$boutique) }}">
                    <i class="bi bi-box-seam me-1"></i> Articles
                </a>
                <a class="list-group-item list-group-item-action" href="{{ route('mgmt.boutiques.tab.ventes',$boutique) }}">
                    <i class="bi bi-cash-coin me-1"></i> Ventes
                </a>
            </div>
            <a href="{{ route('mgmt.boutiques.index') }}" class="btn btn-white btn-sm">
                <i class="bi bi-chevron-left"></i> Retour
            </a>
        </div>
    </div>

    <div class="col-12 col-lg-9">
        <div class="card-soft p-3">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="m-0">Mouvements de la boutique</h5>
            </div>

            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Article</th>
                        <th>Magasin</th>
                        <th class="text-end">Qté</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($mouvements as $m)
                    <tr>
                        <td>{{ optional($m->date)->format('d/m/Y H:i') ?? $m->created_at?->format('d/m/Y H:i') }}</td>
                        <td>
                            <span class="badge {{ $m->type==='sortie'?'bg-danger-subtle text-danger':'bg-success-subtle text-success' }}">
                                {{ ucfirst($m->type) }}
                            </span>
                        </td>
                        <td>{{ $m->article->nom ?? '—' }}</td>
                        <td>{{ $m->magasin->nom ?? '—' }}</td>
                        <td class="text-end">{{ number_format($m->quantite,0,',',' ') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-muted">Aucun mouvement.</td>
                    </tr>
                    @endforelse
                </tbody>
                </table>
            </div>

            <div class="mt-2">
                {{ $mouvements->withQueryString()->links() }}
            </div>
        </div>
    </div>
</div>
@endsection
