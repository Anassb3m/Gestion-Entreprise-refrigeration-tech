@props(['document'=>null])
@php
    $lines = old('products', $document?->products->toArray() ?? []);
    $lines = is_array($lines) && $lines ? array_values($lines) : [[]];
@endphp
<section class="line-items">
    <header><h2>Produits et services</h2><button type="button" class="btn btn-outline-primary" id="add-row"><x-symbol name="plus"/> Ajouter une ligne</button></header>
    <div id="products-list">
        @foreach($lines as $i => $line)
            <div class="product-line">
                @foreach(['designation'=>'Désignation','unite'=>'Unité','quantite'=>'Quantité','prix_unitaire'=>'Prix HT (DH)'] as $key=>$label)
                    <label class="form-label">{{ $label }}
                        <input class="form-control" name="products[{{ $i }}][{{ $key }}]" required
                            @if($key==='quantite') type="number" min="1" step="1"
                            @elseif($key==='prix_unitaire') type="number" step="0.01" min="0"
                            @else type="text" maxlength="255" @endif
                            value="{{ is_scalar($line[$key] ?? null) ? $line[$key] : ($key==='quantite' ? 1 : '') }}">
                    </label>
                @endforeach
                <button type="button" class="btn btn-outline-danger remove-row">Retirer</button>
                <details class="auxiliary" @if($errors->has("products.$i.reference")) open @endif>
                    <summary>Référence (facultatif)</summary>
                    <label class="form-label">Référence interne
                        <input class="form-control" name="products[{{ $i }}][reference]" maxlength="255" value="{{ is_scalar($line['reference'] ?? null) ? $line['reference'] : '' }}">
                    </label>
                </details>
            </div>
        @endforeach
    </div>
    <div class="row g-3 mt-2 align-items-end">
        <label class="form-label col-sm-3">Remise globale (%)
            <input name="discount" id="discount" class="form-control" type="number" min="0" max="100" step="0.01" value="{{ old('discount',($document?->discount_bp ?? 0)/100) }}" required>
        </label>
        <label class="form-label col-sm-3">TVA (%)
            <input name="vat" id="vat" class="form-control" type="number" min="0" max="100" step="0.01" value="{{ old('vat',$document ? $document->tax_bp/100 : auth()->user()->organization->issuer()['vat']) }}" required>
        </label>
        <div class="col-sm-6 text-sm-end small mb-2" aria-live="polite" id="price-summary"></div>
    </div>
    <label class="document-total">Total TTC (DH) <input class="form-control" id="total" name="total" readonly></label>
</section>
