@extends('layouts.app_modern')

@php
    // boîte active: inbox (par défaut) ou sent
    $box = request('box','inbox');
@endphp

@section('title', 'Messages')
@section('breadcrumb', 'Messages')

@section('content')
    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Messages</div>
                <div class="text-muted">Gérez vos messages reçus et envoyés.</div>
            </div>

            <div class="toolbar d-flex gap-2">
                <a href="{{ route('messages.create') }}" class="btn btn-blue">
                    <i class="bi bi-plus-lg me-1"></i> Nouveau
                </a>
                <a href="{{ route('messages.index', ['box'=>$box]) }}" class="btn btn-white">
                    <i class="bi bi-arrow-clockwise me-1"></i> Actualiser
                </a>

                {{-- Boutons d’actions sur sélection (facultatif) --}}
                <button form="msg-bulk" type="submit" name="action" value="read" class="btn btn-white">
                    <i class="bi bi-envelope-open me-1"></i> Marquer lu
                </button>
                <button form="msg-bulk" type="submit" name="action" value="delete" class="btn btn-red">
                    <i class="bi bi-trash3 me-1"></i> Supprimer
                </button>
            </div>
        </div>

        {{-- Onglets --}}
        <div class="mt-3 d-flex gap-2">
            <a href="{{ route('messages.index', ['box'=>'inbox']) }}"
                class="btn {{ $box==='inbox' ? 'btn-blue' : 'btn-white' }}">Réception</a>
            <a href="{{ route('messages.index', ['box'=>'sent']) }}"
                class="btn {{ $box==='sent' ? 'btn-blue' : 'btn-white' }}">Envoyés</a>
        </div>
    </div>

    {{-- Tableau des messages --}}
    <form id="msg-bulk" method="POST" action="{{ route('messages.index', ['box'=>$box]) }}" class="card-soft p-0">
        @csrf
        <div class="table-responsive">
            <table class="table table-modern table-hover align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width:48px;">
                            <input type="checkbox" class="form-check-input"
                                onclick="document.querySelectorAll('.msg-row').forEach(cb=>cb.checked=this.checked)">
                        </th>
                        <th style="width:26%">{{ $box==='inbox' ? 'De' : 'À' }}</th>
                        <th>Sujet</th>
                        <th style="width:180px">Date</th>
                        <th style="width:120px" class="text-center">Statut</th>
                        <th style="width:84px" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                @forelse($messages as $m)
                    <tr>
                        <td>
                            <input type="checkbox" name="ids[]" value="{{ $m->id }}" class="form-check-input msg-row">
                        </td>
                        <td class="cell-muted">
                            {{ $box==='inbox' ? ($m->expediteur_nom ?? '—') : ($m->destinataire_nom ?? '—') }}
                        </td>
                        <td>
                            <a href="{{ route('messages.show', $m) }}" class="text-decoration-none">
                            {{ $m->sujet }}
                            </a>
                        </td>
                        <td class="cell-muted">
                            {{ optional($m->created_at)->format('d/m/Y H:i') }}
                        </td>
                        <td class="text-center">
                            @if(!empty($m->lu) || $box==='sent')
                            <span class="badge bg-success-subtle text-success">Lu</span>
                            @else
                            <span class="badge bg-warning-subtle text-warning">Nouveau</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <form method="POST" action="{{ route('messages.destroy', $m) }}"
                                onsubmit="return confirm('Supprimer ce message ?')" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-white" title="Supprimer">
                                <i class="bi bi-trash3"></i>
                            </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 cell-muted">Aucun message</td>
                    </tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </form>

    {{-- Pagination --}}
    <div class="d-flex justify-content-end mt-3">
        {{ $messages->withQueryString()->links() }}
    </div>
@endsection
