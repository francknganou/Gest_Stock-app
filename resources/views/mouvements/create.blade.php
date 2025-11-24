@extends('layouts.app_modern')

@section('title','Mouvements / Nouveau')
@section('breadcrumb','Mouvements / Nouveau')

@section('content')

    {{-- En-tête + actions (même style que Ventes) --}}
    <div class="card-soft p-4 mb-3">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <div class="section-title mb-1">Créer un mouvement (Employé)</div>
                <div class="text-muted">Enregistrer une entrée, une sortie ou un retour pour votre boutique.</div>
            </div>
            <div class="d-flex gap-2">
                <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                    <i class="bi bi-arrow-left me-1"></i> Annuler / Retour
                </a>
            </div>
        </div>
    </div>

    {{-- Formulaire --}}
    <form method="POST" action="{{ route('mouvements.store') }}" class="card-soft p-4" id="mvForm">
        @csrf

        {{-- messages d’erreur --}}
        @if ($errors->any())
            <div class="alert alert-danger small">
                <div class="fw-semibold mb-1">Veuillez corriger les erreurs suivantes :</div>
                <ul class="m-0 ps-3">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- rangée 1 : type + article + quantité --}}
        <div class="row g-3">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted">Type de mouvement</label>
                <select class="form-select" name="type" id="type">
                    <option value="entree" {{ old('type','entree')==='entree' ? 'selected' : '' }}>Entrée (dans ma boutique)</option>
                    <option value="sortie"  {{ old('type')==='sortie' ? 'selected' : '' }}>Sortie (depuis ma boutique)</option>
                    <option value="retour"  {{ old('type')==='retour' ? 'selected' : '' }}>Retour (vers la source)</option>
                </select>
            </div>

            <div class="col-12 col-md-5">
                <label class="form-label small text-muted">Article</label>
                <select class="form-select" name="article_id" id="article_id" required disabled>
                    <option value="">  Choisir un article  </option>
                    {{-- rempli automatiquement après choix du magasin --}}
                </select>
                </div>

            <div class="col-12 col-md-3">
                <label class="form-label small text-muted">Quantité</label>
                <input type="number" min="1" name="quantite" value="{{ old('quantite',1) }}" class="form-control" required>
            </div>
        </div>

        {{-- rangée 2 : provenance / scénarios --}}
        <div class="row g-3 mt-1">
            <div class="col-12 col-md-4">
                <label class="form-label small text-muted">Provenance / Scénario</label>
                <select class="form-select" name="provenance" id="provenance">
                    {{-- Employé autorisé : magasin → moi, boutique → moi, moi → autre (sortie), retour depuis moi --}}
                    <option value="magasin_to_me"     {{ old('provenance')==='magasin_to_me' ? 'selected' : '' }}>
                        D’un magasin → ma boutique
                    </option>
                    <option value="boutique_to_me"    {{ old('provenance')==='boutique_to_me' ? 'selected' : '' }}>
                        D’une autre boutique → ma boutique
                    </option>
                    <option value="me_to_other"       {{ old('provenance')==='me_to_other' ? 'selected' : '' }}>
                        De ma boutique → autre boutique (sortie)
                    </option>
                    <option value="return_from_me"    {{ old('provenance')==='return_from_me' ? 'selected' : '' }}>
                        Retour depuis ma boutique → boutique source
                    </option>
                </select>
            </div>

            {{-- magasin source (si magasin → moi) --}}
            <div class="col-12 col-md-4" data-block="magasin">
                <label class="form-label small text-muted">Magasin source</label>
                <select class="form-select" name="magasin_id" id="magasin_id"
                    data-endpoint="{{ route('api.magasin.articles',['magasin'=>'__ID__']) }}">
                    <option value=""> Sélectionner </option>
                    @foreach(($magasins ?? []) as $m)
                    <option value="{{ $m->id }}" {{ old('magasin_id')==$m->id ? 'selected' : '' }}>
                        {{ $m->nom }}
                    </option>
                @endforeach
            </select>

            </div>

            {{-- boutique source (si boutique → moi) --}}
            <div class="col-12 col-md-4" data-block="origin_boutique">
                <label class="form-label small text-muted">Boutique source</label>
                <select class="form-select" name="origin_boutique_id" id="origin_boutique_id">
                    <option value=""> Sélectionner </option>
                    @foreach(($boutiques ?? []) as $b)
                        @if(isset($boutiqueId) && $b->id == $boutiqueId) @continue @endif
                        <option value="{{ $b->id }}" {{ old('origin_boutique_id')==$b->id ? 'selected' : '' }}>
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- boutique destination (si moi → autre ou retour) --}}
            <div class="col-12 col-md-4" data-block="destination_boutique">
                <label class="form-label small text-muted">Boutique destination</label>
                <select class="form-select" name="destination_boutique_id" id="destination_boutique_id">
                    <option value=""> Sélectionner </option>
                    @foreach(($boutiques ?? []) as $b)
                        @if(isset($boutiqueId) && $b->id == $boutiqueId) @continue @endif
                        <option value="{{ $b->id }}" {{ old('destination_boutique_id')==$b->id ? 'selected' : '' }}>
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- rangée 3 : notes (facultatif) --}}
        <div class="row g-3 mt-1">
            <div class="col-12">
                <label class="form-label small text-muted">Notes (optionnel)</label>
                <textarea name="notes" class="form-control" rows="2" placeholder="Information complémentaire…">{{ old('notes') }}</textarea>
            </div>
        </div>

        {{-- hidden : la boutique de l’employé (sécurité côté front ; côté back on impose aussi) --}}
        @if(isset($boutiqueId))
            <input type="hidden" name="boutique_id" value="{{ $boutiqueId }}">
        @endif

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-blue" id="btnSubmit">
                <i class="bi bi-check2-circle me-1"></i> Enregistrer
            </button>
            <a href="{{ route('mouvements.index') }}" class="btn btn-white">
                Annuler
            </a>
        </div>
    </form>

@endsection

@push('scripts')
    <script>
        (function () {
            const $type = document.getElementById('type');
            const $prov = document.getElementById('provenance');
            const selMag  = document.getElementById('magasin_id');
            const selArt  = document.getElementById('article_id');

            async function loadArticlesForMagasin(id){
                selArt.innerHTML = '<option value=""> — Choisir un article — </option>';
                selArt.disabled = true;
                if(!id) return;

                const urlTpl = selMag.dataset.endpoint; // .../api/magasins/__ID__/articles
                const url = urlTpl.replace('__ID__', id);

                try{
                    const resp = await fetch(url, {headers:{'X-Requested-With':'XMLHttpRequest'}});
                    const data = await resp.json();
                    data.forEach(a=>{
                        const opt = document.createElement('option');
                        opt.value = a.id; opt.textContent = a.nom;
                        selArt.appendChild(opt);
                    });
                    selArt.disabled = false;

                    // si old('article_id') existait (retour validation), on le réapplique
                    const oldId = "{{ old('article_id') }}";
                    if(oldId){ selArt.value = oldId; }
                }catch(e){ console.error(e); }
            }

            selMag?.addEventListener('change', e => loadArticlesForMagasin(e.target.value));

            // init si un magasin est pré-sélectionné par old()
            if(selMag && selMag.value){ loadArticlesForMagasin(selMag.value); }

            // blocs à piloter
            const blocks = {
                magasin:            document.querySelector('[data-block="magasin"]'),
                origin_boutique:    document.querySelector('[data-block="origin_boutique"]'),
                destination_boutique: document.querySelector('[data-block="destination_boutique"]'),
            };

            // mapping scénario -> blocs visibles
            const map = {
                'magasin_to_me':       ['magasin'],
                'boutique_to_me':      ['origin_boutique'],
                'me_to_other':         ['destination_boutique'],
                'return_from_me':      ['destination_boutique'],
            };

            function syncTypeWithScenario() {
                const p = $prov.value;
                if (p === 'magasin_to_me' || p === 'boutique_to_me') $type.value = 'entree';
                else if (p === 'me_to_other') $type.value = 'sortie';
                else if (p === 'return_from_me') $type.value = 'retour';
            }

            function showForScenario() {
                const p = $prov.value;
                const visible = map[p] || [];

                Object.entries(blocks).forEach(([key, el]) => {
                    if (!el) return;
                    const select = el.querySelector('select');
                    const mustShow = visible.includes(key);

                    if (mustShow) {
                        el.classList.remove('d-none');
                        if (select) { select.disabled = false; select.required = true; }
                    } else {
                        el.classList.add('d-none');
                        if (select) {
                            select.disabled = true;
                            select.required = false;
                            if (select.value) select.value = '';
                        }
                    }
                });
            }

            $prov.addEventListener('change', () => {
                syncTypeWithScenario();
                showForScenario();
            });

            // init au chargement
            document.addEventListener('DOMContentLoaded', () => {
                syncTypeWithScenario();
                showForScenario();
            });
        })();
    </script>
@endpush

