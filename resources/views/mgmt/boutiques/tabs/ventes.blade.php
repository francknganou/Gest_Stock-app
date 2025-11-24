@extends('layouts.app_modern')
@section('title','Gestion Boutiques • '.$boutique->nom.' • Ventes')
@section('breadcrumb','Gestion Boutiques')

@section('content')
    <div class="row g-3">
        <div class="col-12 col-lg-3">
            <div class="card-soft p-3 h-100">
                <div class="fw-semibold mb-2">{{ $boutique->nom }}</div>
                <div class="list-group small mb-3">
                    <a class="list-group-item list-group-item-action" href="{{ route('mgmt.boutiques.tab.mouvements',$boutique) }}">
                        <i class="bi bi-arrow-left-right me-1"></i> Mouvements
                    </a>
                    <a class="list-group-item list-group-item-action" href="{{ route('mgmt.boutiques.tab.articles',$boutique) }}">
                        <i class="bi bi-box-seam me-1"></i> Articles
                    </a>
                    <a class="list-group-item list-group-item-action active" href="#">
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
                    <h5 class="m-0">Ventes</h5>
                    <div class="fw-semibold">Total : {{ number_format($total,0,',',' ') }}</div>
                </div>
                <div class="table-responsive">
                    <table class="table table-sm table-hover align-middle">
                        <thead>
                            <tr>
                            <th>Date</th>
                            <th>Vendeur</th>
                            <th class="text-end">Montant TTC</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($ventes as $v)
                            <tr>
                                <td>{{ $v->date?->format('d/m/Y H:i') ?? $v->created_at?->format('d/m/Y H:i') }}</td>
                                <td>{{ $v->user->name ?? '—' }}</td>
                                <td class="text-end">{{ number_format($v->montant_ttc ?? 0,0,',',' ') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-muted">Aucune vente.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-2">
                    {{ $ventes->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
@endsection
