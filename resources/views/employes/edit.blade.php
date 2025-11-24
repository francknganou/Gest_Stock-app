@extends('layouts.app_modern')

@section('title','Employés / Modifier')
@section('breadcrumb','Employés / Modifier')

@section('content')

<div class="card-soft p-4 mb-3">
    <div class="section-title mb-1">Modifier : {{ $employe->nom }}</div>
    <div class="text-muted">Mettez à jour les informations de l’employé.</div>
</div>

<form method="POST" action="{{ route('employes.update',$employe->id) }}" class="card-soft p-4">
    @csrf
    @method('PUT')

    @if ($errors->any())
        <div class="alert alert-danger small">
            <div class="fw-semibold mb-1">Veuillez corriger :</div>
            <ul class="m-0 ps-3">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="row g-3 align-items-end">
        {{-- NOM --}}
        <div class="col-md-6">
            <label class="form-label small text-muted">Nom *</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $employe->nom) }}" required>
        </div>

        {{-- EMAIL --}}
        <div class="col-md-6">
            <label class="form-label small text-muted">Email *</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $employe->email ?? ($employe->user->email ?? '')) }}" required>
        </div>

        {{-- BOUTIQUE --}}
        <div class="col-md-6">
            <label class="form-label small text-muted">Boutique (optionnel)</label>
            <select name="boutique_id" class="form-select">
                <option value="">Non spécifié</option>
                @foreach($boutiques as $b)
                    <option value="{{ $b->id }}" {{ old('boutique_id',$employe->boutique_id)==$b->id ? 'selected' : '' }}>
                        {{ $b->nom }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="d-flex gap-2 mt-4">
        <a href="{{ route('employes.index') }}" class="btn btn-white">Annuler</a>
        <button type="submit" class="btn btn-blue"><i class="bi bi-check2-circle me-1"></i> Mettre à jour</button>
    </div>
</form>
@endsection
