@section('breadcrumb','Vente / Nouvelle')
@section('title','Nouvelle vente')
@extends('layouts.app_modern')

@section('content')
<div class="container-fluid py-3">
    <div class="d-flex align-items-center justify-content-between mb-3">
        <div>
            <h1 class="h3 m-0">Nouvelle vente</h1>
            <div class="stat-badge mt-1">Saisis les informations puis enregistre la vente.</div>
        </div>

        <div class="toolbar d-flex gap-2">
            <a href="{{ route('ventes.index') }}" class="btn btn-white">Annuler</a>
            <button form="venteForm" class="btn btn-blue">
                <i class="bi bi-check2-circle me-1"></i> Enregistrer
            </button>
        </div>
    </div>

    <div class="card-soft p-3 p-md-4">
        <form id="venteForm" action="{{ route('ventes.store') }}" method="POST" class="row g-3">
            @csrf

            {{-- Ligne 1 : Boutique + Client --}}
            <div class="col-md-4">
                <label class="form-label">Boutique</label>
                <select name="boutique_id" class="form-select" required>
                    @foreach($boutiques as $b)
                        <option value="{{ $b->id }}" @selected(old('boutique_id', $boutique_defaut_id ?? null) == $b->
                            {{ $b->nom }}
                        </option>
                    @endforeach
                </select>
                @error('boutique_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-md-8">
                <label class="form-label">Client (optionnel)</label>
                <input type="text" name="client" class="form-control" placeholder="Nom du client (facultatif)" value="{{ old('client') }}">
                @error('client') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Ligne 2 : Article + Quantité + Prix --}}
            <div class="col-md-6">
                <label class="form-label">Article</label>
                <select name="article_id" id="article_id" class="form-select" required>
                    @foreach($articles as $a)
                        <option
                            value="{{ $a->id }}"
                            data-prix="{{ $a->prix ?? '' }}"
                            data-stock="{{ $a->stock_disponible ?? '' }}"
                            @selected(old('article_id') == $a->
                            {{ $a->nom }}
                            @if(isset($a->stock_disponible)) ( stock: {{ $a->stock_disponible }})
                            @endif
                        </option>
                    @endforeach
                </select>
                @error('article_id') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label">Quantité</label>
                <input type="number" name="quantite" id="quantite" class="form-control" min="1" step="1" value="{{ old('quantite',1) }}" required>
                @error('quantite') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            <div class="col-6 col-md-3">
                <label class="form-label d-flex align-items-center justify-content-between">
                    <span>Prix unitaire</span>
                    <span class="cell-muted small">(vide = prix boutique)</span>
                </label>

                <div class="input-group">
                    <input type="number" name="prix_unitaire" id="prix_unitaire" class="form-control" min="0" step="0.01" value="{{ old('prix_unitaire') }}" placeholder="auto">
                    <span class="input-group-text">XAF</span>
                </div>
                @error('prix_unitaire') <div class="text-danger small">{{ $message }}</div> @enderror
            </div>

            {{-- Résumé --}}
            <div class="col-12">
                <div class="d-flex flex-wrap gap-2 align-items-center">
                    <div class="stat-badge" id="resumeLigne">
                        Total estimé : <strong id="totalEstime" class="ms-1"></strong>
                    </div>
                    <div class="stat-badge">
                        Stock dispo : <strong id="stockDispo" class="ms-1"></strong>
                    </div>
                </div>
            </div>

            {{-- Boutons mobiles (doublon utile) --}}
            <div class="col-12 d-md-none mt-2">
                <div class="d-flex gap-2">
                    <a href="{{ route('ventes.index') }}" class="btn btn-white w-50">Annuler</a>
                    <button class="btn btn-blue w-50">Enregistrer</button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
(function () {
    const fmt = new Intl.NumberFormat('fr-FR');
    const articleSel   = document.getElementById('article_id');
    const qteInput     = document.getElementById('quantite');
    const prixInput    = document.getElementById('prix_unitaire');
    const totalEstime  = document.getElementById('totalEstime');
    const stockDispoEl = document.getElementById('stockDispo');

    function getSelectedData(attr){
        const opt = articleSel.options[articleSel.selectedIndex];
        return opt ? opt.getAttribute(attr) : null;
    }

    function refreshStockBadge(){
        const s = getSelectedData('data-stock');
        stockDispoEl.textContent = s ? s : '—';
        if (s && qteInput.value) {
            const ok = Number(qteInput.value) <= Number(s);
            stockDispoEl.parentElement.classList.toggle('text-danger', !ok);
        } else {
            stockDispoEl.parentElement.classList.remove('text-danger');
        }
    }

    function refreshTotal(){
        const q = Number(qteInput.value || 0);
        let p = Number(prixInput.value || 0);
        if (!p) {
            const auto = Number(getSelectedData('data-prix') || 0);
            if (auto) p = auto;
        }
        const t = q * p;
        totalEstime.textContent = t ? fmt.format(t) + ' XAF' : '—';
    }

    function maybeAutofillPrice(){
        // si prix vide, injecte le prix article
        if (!prixInput.value) {
            const auto = getSelectedData('data-prix');
            if (auto) prixInput.value = auto;
        }
    }

    articleSel.addEventListener('change', () => {
        maybeAutofillPrice();
        refreshStockBadge();
        refreshTotal();
    });
    qteInput.addEventListener('input', () => {
        refreshStockBadge();
        refreshTotal();
    });
    prixInput.addEventListener('input', refreshTotal);

    // init
    maybeAutofillPrice();
    refreshStockBadge();
    refreshTotal();
})();
</script>
@endpush

