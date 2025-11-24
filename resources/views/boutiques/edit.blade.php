@extends('layouts.app_modern')

@section('title','Modifier : '.$boutique->nom)
@section('breadcrumb','Boutiques / Modifier')

@section('content')

  {{-- En-tête + actions --}}
  <div class="card-soft p-4 mb-3">
    <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
      <div>
        <div class="section-title mb-1">Modifier : {{ $boutique->nom }}</div>
        <div class="text-muted">Mettez à jour les informations de la boutique.</div>
      </div>

      <div class="toolbar d-flex gap-2">
        <a href="{{ route('boutiques.index') }}" class="btn btn-white">
          <i class="bi bi-arrow-left me-1"></i> Annuler
        </a>
        <button type="submit" form="form-boutique" class="btn btn-blue">
          <i class="bi bi-check2-circle me-1"></i> Mettre à jour
        </button>
      </div>
    </div>
  </div>

  {{-- Formulaire --}}
  <form id="form-boutique" action="{{ route('boutiques.update',$boutique) }}" method="POST" class="card-soft p-4">
    @csrf
    @method('PUT')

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
        <input type="text" name="nom" class="form-control" value="{{ old('nom',$boutique->nom) }}" required autofocus>
      </div>
    </div>

    <div class="d-flex justify-content-end gap-2 mt-4">
      <a href="{{ route('boutiques.index') }}" class="btn btn-white">Annuler</a>
      <button type="submit" class="btn btn-blue">Mettre à jour</button>
    </div>
  </form>

@endsection
