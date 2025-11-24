@extends('layouts.app_modern')

@section('title', 'Détail de la vente #'.$vente->id)
@section('breadcrumb', 'Ventes / Détail')

@section('content')
<div class="row g-3">

    {{-- Carte infos principales --}}
    <div class="col-lg-5">
        <div class="card card-soft p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h5 class="mb-0 fw-bold">
                    Vente #{{ $vente->id }}
                </h5>
                <span class="badge bg-primary-subtle text-primary">
                    {{ $vente->date 
                        ? \Carbon\Carbon::parse($vente->date)->format('d/m/Y H:i') 
                        : ( $vente->created_at ? $vente->created_at->format('d/m/Y H:i') : '' ) 
                    }}
                </span>
            </div>

            <hr>

            <dl class="row mb-0">
                <dt class="col-5 text-muted">Boutique</dt>
                <dd class="col-7">
                    {{ $vente->boutique->nom ?? '—' }}
                </dd>

                <dt class="col-5 text-muted">Vendeur</dt>
                <dd class="col-7">
                    {{ $vente->user->name ?? '—' }}
                </dd>

                <dt class="col-5 text-muted">Client</dt>
                <dd class="col-7">
                    {{ $vente->client ?: '—' }}
                </dd>

                <dt class="col-5 text-muted">Total HT</dt>
                <dd class="col-7">
                    {{ number_format($vente->total_ht ?? 0, 0, ',', ' ') }} FCFA
                </dd>

                <dt class="col-5 text-muted">Total TTC</dt>
                <dd class="col-7 fw-semibold">
                    {{ number_format($vente->total_ttc ?? 0, 0, ',', ' ') }} FCFA
                </dd>

                <dt class="col-5 text-muted">Nb. lignes</dt>
                <dd class="col-7">
                    {{ $vente->lignes->count() }}
                </dd>
            </dl>

            <div class="mt-3">
                <a href="{{ route('ventes.index') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left"></i> Retour aux ventes
                </a>
            </div>
        </div>
    </div>

    {{-- Carte lignes de vente --}}
    <div class="col-lg-7">
        <div class="card card-soft p-3 h-100 d-flex flex-column">

            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0 fw-bold">Lignes de la vente</h5>

                <div class="d-flex gap-2">
                    {{-- Tu pourras brancher ces boutons sur tes routes d’impression/export plus tard --}}
                    {{-- <a href="{{ route('ventes.print', $vente) }}" class="btn btn-white btn-sm">
                        <i class="bi bi-printer"></i> Imprimer
                    </a> --}}
                    <a href="{{ route('ventes.index') }}" class="btn btn-blue btn-sm">
                        <i class="bi bi-list"></i> Liste des ventes
                    </a>
                </div>
            </div>

            <div class="table-responsive flex-grow-1">
                <table class="table table-modern table-hover align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Article</th>
                            <th class="text-center" style="width: 100px;">Quantité</th>
                            <th class="text-end" style="width: 140px;">Prix unitaire</th>
                            <th class="text-end" style="width: 160px;">Total ligne</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vente->lignes as $ligne)
                            <tr>
                                <td>
                                    <div class="fw-semibold">
                                        {{ $ligne->article->nom ?? 'Article supprimé' }}
                                    </div>
                                    @if(!empty($ligne->article->reference))
                                        <div class="small text-muted">
                                            Ref : {{ $ligne->article->reference }}
                                        </div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    {{ $ligne->quantite }}
                                </td>
                                <td class="text-end">
                                    {{ number_format($ligne->prix_unitaire ?? 0, 0, ',', ' ') }} FCFA
                                </td>
                                <td class="text-end fw-semibold">
                                    {{ number_format($ligne->total_ligne ?? 0, 0, ',', ' ') }} FCFA
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-4">
                                    Aucune ligne pour cette vente.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                    <tfoot>
                        <tr>
                            <th colspan="3" class="text-end">Total TTC</th>
                            <th class="text-end fw-bold">
                                {{ number_format($vente->total_ttc ?? 0, 0, ',', ' ') }} FCFA
                            </th>
                        </tr>
                    </tfoot>
                </table>
            </div>

        </div>
    </div>

</div>
@if(!empty($modePrint))
    <script>
        window.addEventListener('load', function () {
            window.print();
        });
    </script>
@endif
@endsection

