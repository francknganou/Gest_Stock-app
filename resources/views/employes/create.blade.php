@extends('layouts.app_modern')

@section('title','Créer un employé')
@section('breadcrumb','Créer un utilisateur')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Créer un employé</div>
                <div class="text-muted">Renseignez les informations principales de l’utilisateur.</div>
            </div>

            <div class="toolbar d-flex gap-2">
                <a href="{{ route('employes.index') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left me-1"></i> Annuler
                </a>
                <button type="submit" form="form-employe" class="btn btn-blue">
                    <i class="bi bi-check2-circle me-1"></i> Créer
                </button>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <form id="form-employe" action="{{ route('employes.store') }}" method="POST" class="card-soft p-4">
        @csrf

        {{-- Erreurs --}}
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
                <label class="form-label">Nom <span class="text-danger">*</span></label>
                <input type="text" name="name" class="form-control" value="{{ old('nom') }}" required autofocus>
            </div>

            <div class="col-12 col-md-6">
                <label class="form-label">Email <span class="text-danger">*</span></label>
                <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
            </div>

            <div class="col-12 col-md-4">
                <label class="form-label">Téléphone</label>
                <input type="text" name="telephone" class="form-control" value="{{ old('telephone') }}" placeholder="+237 6xx xx xx xx">
            </div>

            <div class="col-md-3">
                <label class="form-label">Rôle *</label>
                <select name="role" id="role-select" class="form-select" required>
                    <option value="employe"  @selected(old('role')=='employe')>Employé</option>
                    <option value="comptable" @selected(old('role')=='comptable')>Comptable</option>
                    <option value="comptable_secondaire" @selected(old('role')=='comptable_secondaire')>
                        Comptable secondaire
                    </option>
                    <option value="admin"    @selected(old('role')=='admin')>Admin</option>
                </select>
            </div>

            <div class="col-md-3" id="boutique-wrapper">
                <label class="form-label">Boutique d’affectation</label>
                <select name="boutique_id" class="form-select">
                    <option value="">{{ __(' Sélectionner ') }}</option>
                    @foreach(($boutiques ?? []) as $b)
                        <option value="{{ $b->id }}" @selected(old('boutique_id')==$b->
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
                <small class="text-muted">
                    Optionnel : utile pour restreindre la saisie des mouvements.
                </small>
            </div>
        </div>

        {{-- Actions bas de page (facultatif) --}}
        <div class="d-flex justify-content-end gap-2 mt-4">
            <a href="{{ route('employes.index') }}" class="btn btn-white">Annuler</a>
            <button type="submit" class="btn btn-blue">Créer</button>
        </div>
    </form>
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const roleSelect = document.getElementById('role-select');
    const boutiqueWrapper = document.getElementById('boutique-wrapper');

    if (!roleSelect || !boutiqueWrapper) return;

    function toggleBoutique() {
        const value = roleSelect.value;

        // Si rôle = Comptable => on cache la boutique
        if (value === 'comptable') {
            boutiqueWrapper.classList.add('d-none');

            // On vide la valeur pour être sûr que ça n'est pas envoyé
            const select = boutiqueWrapper.querySelector('select[name="boutique_id"]');
            if (select) select.value = '';
        } else {
            boutiqueWrapper.classList.remove('d-none');
        }
    }

    roleSelect.addEventListener('change', toggleBoutique);
    toggleBoutique(); // état initial (utile en cas de validation avec erreurs)
});
</script>
@endpush

@endsection
