@extends('layouts.app_modern')

@section('title', 'Pilotage Comptable')
@section('breadcrumb', 'Comptabilité / Pilotage')

@section('content')

    {{-- En-tête --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Pilotage des Boutiques</div>
                <div class="text-muted">Vue d’ensemble des ventes, entrées et sorties par boutique.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('dashboard') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left me-1"></i> Retour au dashboard
                </a>
            </div>
        </div>
    </div>

    {{-- Tableau principal --}}
    <div class="card-soft p-4">
        <div class="table-responsive">
            <table class="table table-modern align-middle table-hover">
                <thead>
                    <tr>
                        <th>Boutique</th>
                        <th class="text-end">Entrées (Qté)</th>
                        <th class="text-end">Sorties (Qté)</th>
                        <th class="text-end">Ventes (FCFA)</th>
                        <th class="text-end">Stock net</th>
                        <th class="text-center">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rows as $r)
                        @php
                            $stock_net = ($r->q_entrees ?? 0) - ($r->q_sorties ?? 0);
                        @endphp
                        <tr>
                            <td class="fw-semibold">{{ $r->nom ?? '—' }}</td>
                            <td class="text-end text-success fw-semibold">
                                {{ number_format($r->q_entrees ?? 0, 0, ',', ' ') }}
                            </td>
                            <td class="text-end text-danger fw-semibold">
                                {{ number_format($r->q_sorties ?? 0, 0, ',', ' ') }}
                            </td>
                            <td class="text-end text-primary fw-semibold">
                                {{ number_format($r->ventes_total ?? 0, 0, ',', ' ') }}
                            </td>
                            <td class="text-end fw-semibold {{ $stock_net > 0 ? 'text-success' : ($stock_net < 0 ? 'text-danger' : 'text-warning') }}">
                                {{ number_format($stock_net, 0, ',', ' ') }}
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('mouvements.index', ['boutique_id' => $r->id]) }}"
                                        class="btn btn-sm btn-white">
                                        <i class="bi bi-arrow-left-right"></i> Mouvements
                                    </a>
                                    <a href="{{ route('ventes.index', ['boutique_id' => $r->id]) }}"
                                        class="btn btn-sm btn-blue">
                                        <i class="bi bi-bar-chart-line"></i> Ventes
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted py-4">
                                Aucune donnée disponible.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
