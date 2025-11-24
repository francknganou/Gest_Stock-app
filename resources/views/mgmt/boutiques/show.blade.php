@extends('layouts.app_modern')
@section('title','Gestion Boutiques • '.$boutique->nom)
@section('breadcrumb','Gestion Boutiques')

@section('content')
    <div class="row g-3">
        {{-- Sous-sidebar --}}
        <div class="col-12 col-lg-3">
            <div class="card-soft p-3 h-100">
                <div class="fw-semibold mb-2">Boutiques</div>
                <a href="{{ route('mgmt.boutiques.index') }}" class="btn btn-sm btn-white mb-2">
                    <i class="bi bi-arrow-left"></i> Retour
                </a>
                {{-- tu peux réinjecter la liste ici si tu veux la garder visible --}}
                <div class="text-muted small">{{ $boutique->nom }}</div>
            </div>
        </div>

        {{-- Contenu --}}
        <div class="col-12 col-lg-9">
            <div class="card-soft p-3">
                <h5 class="mb-3">{{ $boutique->nom }}</h5>

                <div class="row g-3">
                    <div class="col-12">
                        <div class="bg-white rounded-3 p-3 border">
                            <h6 class="mb-2">Articles présents</h6>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead>
                                        <tr>
                                            <th>Article</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                    @forelse($articles as $a)
                                        <tr>
                                            <td>{{ $a->nom }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td class="text-muted">Aucun article trouvé.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-white rounded-3 p-3 border">
                            <h6 class="mb-2">Mouvements du jour</h6>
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
                                    @forelse($mouvementsJour as $m)
                                        <tr>
                                            <td>{{ optional($m->date)->format('d/m H:i') ?? $m->created_at->format('d/m H:i') }}</td>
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
                                            <td colspan="5" class="text-muted">Aucun mouvement aujourd’hui.</td>
                                        </tr>
                                    @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-white rounded-3 p-3 border">
                            <div class="d-flex justify-content-between align-items-center">
                                <h6 class="mb-2">Ventes récentes</h6>
                                <div class="fw-semibold">Total : {{ number_format($ventesTotal,0,',',' ') }}</div>
                            </div>
                            <div class="table-responsive">
                                <table class="table table-sm table-hover">
                                    <thead><tr><th>Date</th><th>Utilisateur</th><th class="text-end">Montant TTC</th></tr></thead>
                                    <tbody>
                                    @forelse($ventes as $v)
                                        <tr>
                                            @php
                                                $dt = $v->date ?? $v->created_at;
                                            @endphp
                                            <td>{{ optional($dt)->format('d/m/Y H:i') }}</td>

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
                        </div>
                    </div>

                    <div class="col-12">
                        <div class="bg-white rounded-3 p-3 border">
                            <h6 class="mb-2">Équipe affectée</h6>
                            <ul class="list-group">
                            @forelse($employes as $u)
                                <li class="list-group-item d-flex justify-content-between">
                                    <span>{{ $u->name }}</span>
                                    <span class="badge bg-light text-dark">{{ $u->role }}</span>
                                </li>
                            @empty
                                <li class="list-group-item text-muted">Personne assignée.</li>
                            @endforelse
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
