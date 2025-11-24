@extends('layouts.app_modern')

@section('title','Détail inventaire')
@section('breadcrumb','Inventaires / Détail')

@section('content')

<div class="card-soft p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-1">
                Inventaire du
                @if($inventaire->date)
                    {{ \Carbon\Carbon::parse($inventaire->date)->format('d/m/Y') }}
                @elseif($inventaire->created_at)
                    {{ $inventaire->created_at->format('d/m/Y') }}
                @else
                    -
                @endif
            </h4>
            <div class="text-muted small">
                Saisi par : {{ optional($inventaire->user)->name ?? '-' }}
            </div>
        </div>

        <div class="d-flex gap-2">
            <a href="{{ route('inventaires.index') }}" class="btn btn-white">
                <i class="bi bi-arrow-left me-1"></i> Retour
            </a>

            @php
                $role = auth()->user()->role ?? null;
            @endphp

            @if(in_array($role, ['admin', 'comptable_secondaire']))
                <a href="{{ route('inventaires.edit', $inventaire) }}" class="btn btn-blue">
                    <i class="bi bi-pencil me-1"></i> Modifier
                </a>
            @endif
        </div>
    </div>
</div>

<div class="row g-3">
    {{-- Bloc Identification / Quantité / Valeur --}}
    <div class="col-lg-7">
        <div class="card-soft p-3 h-100">
            <h6 class="mb-2">Informations principales</h6>

            <dl class="row small mb-0">
                <dt class="col-sm-4">Article</dt>
                <dd class="col-sm-8">
                    {{ optional($inventaire->article)->nom ?? '-' }}
                    @if($inventaire->reference_code)
                        <span class="text-muted">({{ $inventaire->reference_code }})</span>
                    @endif
                </dd>

                <dt class="col-sm-4">Quantité en stock</dt>
                <dd class="col-sm-8">{{ $inventaire->quantite_stock ?? 0 }}</dd>

                <dt class="col-sm-4">Quantité commandée</dt>
                <dd class="col-sm-8">{{ $inventaire->quantite_commandee ?? 0 }}</dd>

                <dt class="col-sm-4">Prix unitaire</dt>
                <dd class="col-sm-8">
                    @if(!is_null($inventaire->prix_unitaire))
                        {{ number_format($inventaire->prix_unitaire, 0, ',', ' ') }} FCFA
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-4">Valeur totale</dt>
                <dd class="col-sm-8">
                    @if(!is_null($inventaire->valeur_totale))
                        {{ number_format($inventaire->valeur_totale, 0, ',', ' ') }} FCFA
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-4">État</dt>
                <dd class="col-sm-8">
                    @switch($inventaire->etat)
                        @case('neuf') Neuf @break
                        @case('usage') Usagé @break
                        @case('endommage') Endommagé @break
                        @default -
                    @endswitch
                </dd>
            </dl>
        </div>
    </div>

    {{-- Bloc Catégorie / Emplacement / Historique --}}
    <div class="col-lg-5">
        <div class="card-soft p-3 h-100">
            <h6 class="mb-2">Localisation & historique</h6>

            <dl class="row small mb-0">
                <dt class="col-sm-4">Catégorie</dt>
                <dd class="col-sm-8">
                    {{ optional($inventaire->categorie)->nom ?? '-' }}
                </dd>

                <dt class="col-sm-4">Emplacement</dt>
                <dd class="col-sm-8">{{ $inventaire->emplacement ?? '-' }}</dd>

                <dt class="col-sm-4">Boutique</dt>
                <dd class="col-sm-8">{{ optional($inventaire->boutique)->nom ?? '-' }}</dd>

                <dt class="col-sm-4">Magasin</dt>
                <dd class="col-sm-8">{{ optional($inventaire->magasin)->nom ?? '-' }}</dd>

                <dt class="col-sm-4">Date d’acquisition</dt>
                <dd class="col-sm-8">
                    @if($inventaire->date_acquisition)
                        {{ \Carbon\Carbon::parse($inventaire->date_acquisition)->format('d/m/Y') }}
                    @else
                        -
                    @endif
                </dd>

                <dt class="col-sm-4">Propriétaire</dt>
                <dd class="col-sm-8">{{ $inventaire->proprietaire ?? '-' }}</dd>

                <dt class="col-sm-4">Commentaire</dt>
                <dd class="col-sm-8">{{ $inventaire->commentaire ?? '-' }}</dd>
            </dl>
        </div>
    </div>
</div>

@endsection
