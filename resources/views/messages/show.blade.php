@extends('layouts.app_modern')

@section('title', $message->sujet)
@section('breadcrumb', 'Messages / Détail')

@section('content')
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">{{ $message->sujet }}</div>
                <div class="text-muted">
                    <span class="me-3"><i class="bi bi-person"></i>
                        De : {{ $message->expediteur_nom ?? '—' }}
                    </span>
                    <span class="me-3"><i class="bi bi-person-check"></i>
                        À : {{ $message->destinataire_nom ?? '—' }}
                    </span>
                    <span><i class="bi bi-clock"></i>
                        {{ optional($message->created_at)->format('d/m/Y H:i') }}
                    </span>
                </div>
            </div>

            <div class="toolbar d-flex gap-2">
                <a href="{{ url()->previous() ?: route('messages.index') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left me-1"></i> Retour
                </a>
                <a href="{{ route('messages.create', ['to'=>$message->expediteur_id, 'subject'=>'Re: '.$message->sujet]) }}"
                class="btn btn-blue">
                    <i class="bi bi-reply me-1"></i> Répondre
                </a>
                <form method="POST" action="{{ route('messages.destroy', $message) }}"
                    onsubmit="return confirm('Supprimer ce message ?')" class="d-inline">
                @csrf @method('DELETE')
                <button class="btn btn-red">
                    <i class="bi bi-trash3 me-1"></i> Supprimer
                </button>
                </form>
            </div>
        </div>
    </div>

    <div class="card-soft p-4">
        <div style="white-space:pre-wrap">{{ $message->contenu }}</div>
    </div>
@endsection
