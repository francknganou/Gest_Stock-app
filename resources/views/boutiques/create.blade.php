@extends('layouts.app_modern')

@section('title','Nouvelle boutique')
@section('breadcrumb','Boutiques / Nouvelle')

@section('content')

  {{-- En-tête + actions --}}
  <div class="card-soft p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <div class="section-title mb-1">Nouvelle boutique</div>
        <div class="text-muted">Créer un point de vente.</div>
      </div>

      <div class="toolbar d-flex gap-2">
        <a href="{{ route('boutiques.index') }}" class="btn btn-white">
          <i class="bi bi-arrow-left me-1"></i> Annuler
        </a>
        {{-- Le bouton cible le formulaire via l’attribut form --}}
        <button type="submit" form="form-boutique" class="btn btn-blue">
          <i class="bi bi-check2-circle me-1"></i> Enregistrer
        </button>
      </div>
    </div>
  </div>

  {{-- Formulaire --}}
  <form id="form-boutique" action="{{ route('boutiques.store') }}" method="POST" class="card-soft p-4">
    @csrf

    {{-- Erreurs de validation --}}
    @if ($errors->any())
      <div class="alert alert-danger">
        <div class="fw-semibold mb-1">Veuillez corriger :</div>
        <ul class="m-0 ps-3">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="row g-3">
      <div class="col-12 col-md-6">
        <label class="form-label">Nom de la boutique <span class="text-danger">*</span></label>
        <input type="text" name="nom" class="form-control" value="{{ old('nom') }}" required autofocus placeholder="Ex. Boutique centre-ville">
        <div class="form-text">Un nom clair pour retrouver rapidement la boutique.</div>
      </div>
    </div>

    {{-- Actions en bas (optionnel, le bouton du haut suffit) --}}
    <div class="d-flex justify-content-end gap-2 mt-4">
      <a href="{{ route('boutiques.index') }}" class="btn btn-white">Annuler</a>
      <button type="submit" class="btn btn-blue">Enregistrer</button>
    </div>
  </form>

@endsection
