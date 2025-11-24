@extends('layouts.app_modern')
@section('title','Gestion Boutiques • '.$boutique->nom.' • Articles')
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
                <a class="list-group-item list-group-item-action active" href="#">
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
            <h5 class="mb-2">Articles — stock écoulé / restant</h5>

            <div class="table-responsive">
                <table class="table table-sm table-hover align-middle">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th class="text-end">Base</th>
                            <th class="text-end">Écoulé</th>
                            <th class="text-end">Restant</th>
                            <th style="width:260px;">Progression</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($articles as $row)
                        @php
                            $pct = $row->base>0 ? round(($row->ecoule/$row->base)*100,1) : 0;
                            $bar = $pct>=75?'bg-success':($pct>=50?'bg-primary':($pct>=30?'bg-warning':($pct>=10?'bg-orange':'bg-danger')));
                        @endphp
                        <tr>
                            <td>{{ $row->article->nom }}</td>
                            <td class="text-end">{{ number_format($row->base,0,',',' ') }}</td>
                            <td class="text-end">{{ number_format($row->ecoule,0,',',' ') }}</td>
                            <td class="text-end">{{ number_format($row->restant,0,',',' ') }}</td>
                            <td>
                                <div class="progress" style="height:8px;">
                                    <div class="progress-bar {{ $bar }}" role="progressbar" style="width: {{ $pct }}%;"></div>
                                </div>
                                <div class="small text-muted mt-1">{{ $pct }}%</div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="5" class="text-muted">Aucun article trouvé.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.bg-orange{ background:#f97316 !important; }
</style>
@endpush
