{{-- Champs communs create + edit --}}
<div class="row g-3">
    <div class="col-md-4">
        <label class="form-label">Référence <span class="text-danger">*</span></label>
        <input type="text" name="reference" class="form-control" required
            value="{{ old('reference', $article->reference ?? '') }}">
        @error('reference') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Nom <span class="text-danger">*</span></label>
        <input type="text" name="nom" class="form-control" required
            value="{{ old('nom', $article->nom ?? '') }}">
        @error('nom') <div class="text-danger small">{{ $message }}</div> @enderror
    </div>

    <div class="col-md-4">
        <label class="form-label">Catégorie</label>
        <select name="categorie_id" class="form-select">
            <option value="">—</option>
            @foreach(($categories ?? []) as $c)
                <option value="{{ $c->id }}" @selected(old('categorie_id',$article->categorie_id ?? null)==$c->id)>
                {{ $c->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label">Stock</label>
        <input type="number" name="stock" class="form-control" min="0"
            value="{{ old('stock', $article->stock ?? 0) }}">
    </div>

    <div class="col-12">
        <label class="form-label">Description</label>
        <textarea name="description" class="form-control" rows="3">{{ old('description', $article->description ?? '') }}</textarea>
    </div>
</div>
