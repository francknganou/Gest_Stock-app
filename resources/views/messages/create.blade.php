@extends('layouts.app_modern')

@section('title', 'Nouveau message')
@section('breadcrumb', 'Messages / Nouveau')

@section('content')
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Nouveau message</div>
                <div class="text-muted">Rédigez et envoyez un message.</div>
            </div>

            <div class="toolbar d-flex gap-2">
                <a href="{{ route('messages.index') }}" class="btn btn-white">
                    <i class="bi bi-x-lg me-1"></i> Annuler
                </a>
                <button type="submit" form="form-message" class="btn btn-blue">
                    <i class="bi bi-send me-1"></i> Envoyer
                </button>
            </div>
        </div>
    </div>

    <form id="form-message" method="POST" action="{{ route('messages.store') }}" class="card-soft p-4">
        @csrf

        @if ($errors->any())
        <div class="alert alert-danger mb-4">
            <div class="fw-semibold mb-1">Veuillez corriger :</div>
            <ul class="m-0 ps-3">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
            </ul>
        </div>
        @endif

        <div class="row g-3">
            <div class="col-12 col-md-6">
                <label class="form-label">Destinataire <span class="text-danger">*</span></label>
                @push('styles')
                    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
                @endpush

                @push('scripts')
                <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
                    <script>
                        document.addEventListener('DOMContentLoaded', () => {
                        $('#destinataire_id').select2({
                            width: '100%',
                            placeholder: 'Rechercher un destinataire…'
                        });
                    });
                </script>
                @endpush

                <select name="destinataire_id" id="destinataire_id" class="form-select" required>
                    <option value=""> Sélectionner </option>
                    @foreach($destinataires as $u)
                        <option value="{{ $u->id }}">
                            {{ $u->name }}
                            @isset($u->role) ({{ ucfirst($u->role) }}) @endisset
                        </option>
                    @endforeach
                </select>
                @error('destinataire_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Sujet <span class="text-danger">*</span></label>
                <input type="text" name="sujet" class="form-control"
                    value="{{ old('sujet', request('subject')) }}" required>
            </div>

            <div class="col-12">
                <label class="form-label">Message <span class="text-danger">*</span></label>
                <textarea name="contenu" rows="8" class="form-control" required>{{ old('contenu') }}</textarea>
            </div>
        </div>

        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('messages.index') }}" class="btn btn-white">Annuler</a>
            <button type="submit" class="btn btn-blue">Envoyer</button>
        </div>
    </form>
@endsection
