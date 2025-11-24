@extends('layouts.app_modern')
@section('breadcrumb','Magasins / Modifier')
@section('title', 'Modifier : '.$magasin->nom)

@section('content')
<div class="container py-4">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 fw-bold m-0">Modifier : {{ $magasin->nom }}</h1>
        </div>
        <a href="{{ route('magasins.index') }}" class="btn btn-white">
            ← Retour à la liste
        </a>
    </div>

    <div class="card-soft p-4">
        <form method="POST" action="{{ route('magasins.update', $magasin) }}" class="row g-3">
            @csrf
            @method('PUT')

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Nom <span class="text-danger">*</span></label>
                <input type="text"
                        name="nom"
                        class="form-control @error('nom') is-invalid @enderror"
                        value="{{ old('nom', $magasin->nom) }}"
                        placeholder="Ex. Magasin Central"
                        required>
                @error('nom') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label fw-semibold">Localisation (optionnel)</label>
                <input type="text"
                        name="localisation"
                        class="form-control @error('localisation') is-invalid @enderror"
                        value="{{ old('localisation', $magasin->localisation) }}"
                        placeholder="Ex. 3ème étage, aile B">
                @error('localisation') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="col-12 d-flex gap-2 mt-2">
                <a href="{{ route('magasins.index') }}" class="btn btn-white">Annuler</a>
                <button type="submit" class="btn btn-blue">Mettre à jour</button>
            </div>
        </form>
    </div>
</div>
@endsection
