@extends('layouts.app_modern')

@section('title','Inventaires')
@section('breadcrumb','Inventaires')

@section('content')

    {{-- En-tête --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-1">Inventaires</h4>
                <div class="text-muted small">Suivi des inventaires réalisés dans l’application.</div>
            </div>

            {{-- Bouton TOUJOURS cliquable --}}
            <a href="{{ route('inventaires.create') }}" class="btn btn-blue">
                <i class="bi bi-clipboard-check me-1"></i> Nouvel inventaire
            </a>
        </div>
    </div>

    <div class="row g-3">
        {{-- Colonne de gauche : petit résumé --}}
        <div class="col-lg-6">
            <div class="card-soft p-3 h-100">
                <h6 class="mb-2">Résumé</h6>

                <p class="text-muted mb-2">
                    Pour le moment, la gestion détaillée des inventaires n’est
                    pas encore implémentée. Cette page est prête pour accueillir
                    les données dès que tu ajouteras le modèle et les tables.
                </p>

                <ul class="small text-muted mb-0">
                    <li>Nombre d’inventaires enregistrés : <strong>{{ $inventaires->count() }}</strong></li>
                    <li>Cette section sera reliée aux mouvements / articles plus tard.</li>
                </ul>
            </div>
        </div>

        {{-- Colonne de droite : liste / tableau --}}
        <div class="col-lg-6">
            <div class="card-soft p-3 h-100">
                <h6 class="mb-2">Derniers inventaires</h6>

                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Date</th>
                                <th>Utilisateur</th>
                                <th>Commentaires</th>
                                <th class="text-end">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                        @forelse($inventaires as $inv)
                            <tr>
                                {{-- PAS de ?-> ici, on teste juste la valeur --}}
                                <td>
                                    {{ $inv->created_at ? $inv->created_at->format('d/m/Y H:i') : '' }}
                                </td>
                                <td>
                                    {{ optional($inv->user)->name ?? '-' }}
                                </td>
                                <td>
                                    {{ \Illuminate\Support\Str::limit($inv->commentaire ?? '', 60) }}
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('inventaires.show', $inv) }}" class="btn btn-sm btn-white">
                                        Voir
                                    </a>

                                    @php $role = auth()->user()->role ?? null; @endphp
                                    @if(in_array($role, ['admin', 'comptable_secondaire']))
                                        <a href="{{ route('inventaires.edit', $inv) }}" class="btn btn-sm btn-blue ms-1">
                                            Modifier
                                        </a>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center text-muted py-3">
                                    Aucun inventaire enregistré pour l’instant.
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Si un jour tu pagines les inventaires, ça gèrera la pagination --}}
                @if($inventaires instanceof \Illuminate\Pagination\AbstractPaginator)
                    <div class="mt-2">
                        {{ $inventaires->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
