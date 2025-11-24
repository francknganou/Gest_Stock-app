@extends('layouts.app_modern')

@section('title','Créer un mouvement')
@section('breadcrumb','Mouvements / Nouveau')

@section('content')

    {{-- En-tête + actions --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Créer un mouvement (Admin)</div>
                <div class="text-muted">Renseignez les informations du mouvement.</div>
            </div>
            <div class="toolbar d-flex gap-2">
                <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left me-1"></i> Retour à la liste
                </a>
            </div>
        </div>
    </div>

    {{-- Messages d’erreur éventuels --}}
    @if ($errors->any())
        <div class="card-soft p-3 mb-3" style="border-left:4px solid #dc3545;">
            <div class="fw-semibold mb-1">Veuillez corriger les erreurs :</div>
            <ul class="m-0 ps-3">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $isEdit = isset($mouvement);
    @endphp
    {{-- Formulaire --}}
    <form method="POST" action="{{ $isEdit ? route('mouvements.update', $mouvement) : route('mouvement.store') }}" class="card-soft p-4">
        @csrf

        @if($isEdit)
            @method('PUT')
        @endif
        {{-- Bloc 1 : Informations générales --}}
        <div class="mb-4">
            <h6 class="text-muted fw-semibold mb-3">Informations générales</h6>
            <div class="row g-3">
                <div class="col-md-4">
                <label class="form-label">Type de mouvement <span class="text-danger">*</span></label>
                <select name="type" class="form-select" required>
                    @php $type = old('type','entree'); @endphp
                    <option value="entree" {{ $type==='entree'?'selected':'' }}>Entrée</option>
                    <option value="sortie"  {{ $type==='sortie'?'selected':'' }}>Sortie</option>
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Utilisateur (auteur) <span class="text-danger">*</span></label>
                <select name="user_id" class="form-select" required>
                    <option value="">  Moi (admin)</option>
                    @foreach(($users ?? []) as $u)
                    <option value="{{ $u->id }}" {{ old('user_id')==$u->id?'selected':'' }}>
                        {{ $u->name }} (id:{{ $u->id }})
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Article <span class="text-danger">*</span></label>
                <select name="article_id" class="form-select" required>
                    @foreach(($articles ?? []) as $a)
                    <option value="{{ $a->id }}" {{ old('article_id')==$a->id?'selected':'' }}>
                        {{ $a->nom ?? $a->libelle }}
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-3">
                <label class="form-label">Quantité <span class="text-danger">*</span></label>
                <input type="number" name="quantite" class="form-control" min="1"
                        value="{{ old('quantite',1) }}" required>
                </div>
            </div>
        </div>

        {{-- Bloc 2 : Localisation / sources / destinations --}}
        <div class="mb-4">
            <h6 class="text-muted fw-semibold mb-3">Localisation</h6>
            <div class="row g-3">
                <div class="col-md-4">
                <label class="form-label">Boutique concernée</label>
                <select name="boutique_id" class="form-select">
                    <option value="">--</option>
                    @foreach(($boutiques ?? []) as $b)
                    <option value="{{ $b->id }}" {{ old('boutique_id')==$b->id?'selected':'' }}>
                        {{ $b->nom }}
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Magasin concerné (optionnel)</label>
                <select name="magasin_id" class="form-select">
                    <option value="">Aucun</option>
                    @foreach(($magasins ?? []) as $m)
                    <option value="{{ $m->id }}" {{ old('magasin_id')==$m->id?'selected':'' }}>
                        {{ $m->nom }}
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Mouvement concerné (optionnel)</label>
                <select name="mouvement_parent_id" class="form-select">
                    <option value=""> Sélectionner </option>
                    @foreach(($mouvements ?? []) as $mv)
                    <option value="{{ $mv->id }}" {{ old('mouvement_parent_id')==$mv->id?'selected':'' }}>
                        #{{ $mv->id }} — {{ optional($mv->article)->nom ?? optional($mv->article)->libelle }} ({{ strtolower($mv->type) }})
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Magasin source</label>
                <select name="magasin_source_id" class="form-select">
                    <option value=""> Sélectionner </option>
                    @foreach(($magasins ?? []) as $m)
                    <option value="{{ $m->id }}" {{ old('magasin_source_id')==$m->id?'selected':'' }}>
                        {{ $m->nom }}
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Boutique source</label>
                <select name="boutique_source_id" class="form-select">
                    <option value=""> Sélectionner </option>
                    @foreach(($boutiques ?? []) as $b)
                    <option value="{{ $b->id }}" {{ old('boutique_source_id')==$b->id?'selected':'' }}>
                        {{ $b->nom }}
                    </option>
                    @endforeach
                </select>
                </div>

                <div class="col-md-4">
                <label class="form-label">Boutique destination</label>
                <select name="boutique_destination_id" class="form-select">
                    <option value=""> Sélectionner </option>
                    @foreach(($boutiques ?? []) as $b)
                    <option value="{{ $b->id }}" {{ old('boutique_destination_id')==$b->id?'selected':'' }}>
                        {{ $b->nom }}
                    </option>
                    @endforeach
                </select>
                </div>
            </div>
        </div>

        {{-- Bloc 3 : Acteurs & notes --}}
        <div class="mb-4">
            <h6 class="text-muted fw-semibold mb-3">Acteurs & Notes</h6>
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label">Employé qui effectue le mouvement (optionnel)</label>
                    <select name="employe_id" class="form-select">
                        <option value=""> Non spécifié </option>
                        @foreach(($employes ?? []) as $e)
                        <option value="{{ $e->id }}" {{ old('employe_id')==$e->id?'selected':'' }}>
                            {{ $e->nom ?? $e->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label class="form-label">Notes (optionnel)</label>
                    <textarea name="notes" rows="4" class="form-control"
                                placeholder="Détails complémentaires…">{{ old('notes') }}</textarea>
                </div>
            </div>
            </div>

            {{-- Actions formulaire --}}
            <div class="d-flex gap-2">
            <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                Annuler
            </a>
            <button type="submit" class="btn btn-blue">
                Créer
            </button>
        </div>

    </form>
@endsection
