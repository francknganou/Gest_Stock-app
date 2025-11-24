{{-- resources/views/magasins/create.blade.php --}}
@extends('layouts.app_modern')

@section('title','Nouveau magasin')
@section('breadcrumb','Magasins / Nouveau')

@section('content')

    {{-- En-tête --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <h4 class="mb-1">Nouveau magasin</h4>
                <div class="text-muted small">
                    Crée un magasin pour gérer les stocks associés.
                </div>
            </div>

            <a href="{{ route('magasins.index') }}" class="btn btn-white">
                <i class="bi bi-arrow-left me-1"></i> Retour à la liste
            </a>
        </div>
    </div>

    {{-- Formulaire --}}
    <div class="card-soft p-4">
        {{-- erreurs de validation --}}
        @if($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">
                    @foreach($errors->all() as $e)
                        <li>{{ $e }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('magasins.store') }}" method="POST" class="row g-3">
            @csrf

            <div class="col-12 col-md-6">
                <label class="form-label">Nom du magasin <span class="text-danger">*</span></label>
                <input type="text"
                    name="nom"
                    class="form-control"
                    value="{{ old('nom') }}"
                    placeholder="Ex. Magasin central"
                    required>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Localisation (optionnel)</label>
                <input type="text"
                    name="localisation"
                    class="form-control"
                    value="{{ old('localisation') }}"
                    placeholder="Ex. Plateau, Abidjan">
            </div>

            <div class="col-12 d-flex justify-content-end gap-2 mt-3">
                <a href="{{ route('magasins.index') }}" class="btn btn-white">
                    Annuler
                </a>
                <button type="submit" class="btn btn-blue">
                    <i class="bi bi-check-lg me-1"></i> Enregistrer
                </button>
            </div>
        </form>
    </div>

@endsection
