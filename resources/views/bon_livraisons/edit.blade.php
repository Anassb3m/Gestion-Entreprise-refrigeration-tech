@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier le Bon de Livraison</h1>
    <form action="{{ route('bon_livraisons.update', $bonLivraison) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $bonLivraison->date ? $bonLivraison->date->format('Y-m-d') : '') }}" required>
            </div>
            <div class="col-md-4">
                <label for="nom_client" class="form-label">Nom du client</label>
                <input type="text" class="form-control" id="nom_client" name="nom_client" value="{{ old('nom_client', $bonLivraison->nom_client) }}" required>
            </div>
            <div class="col-md-4">
                <label for="ice_client" class="form-label">ICE du client</label>
                <input type="text" class="form-control" id="ice_client" name="ice_client" value="{{ old('ice_client', $bonLivraison->ice_client) }}" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8">
                <label for="adresse_client" class="form-label">Adresse du client</label>
                <input type="text" class="form-control" id="adresse_client" name="adresse_client" value="{{ old('adresse_client', $bonLivraison->adresse_client) }}" required>
            </div>
            <div class="col-md-4">
                <label for="trimestre_id" class="form-label">Trimestre</label>
                <select class="form-select" id="trimestre_id" name="trimestre_id" required>
                    <option value="">Sélectionner un trimestre</option>
                    @foreach($trimestres as $trimestre)
                        <option value="{{ $trimestre->id }}" {{ old('trimestre_id', $bonLivraison->trimestre_id) == $trimestre->id ? 'selected' : '' }}>{{ $trimestre->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="mb-3">
            <label for="total" class="form-label">Total</label>
            <input type="number" step="0.01" class="form-control" id="total" name="total" value="{{ old('total', $bonLivraison->total) }}" required readonly>
        </div>
        <h4>Produits</h4>
        <table class="table table-bordered" id="products-table">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>Unité</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @foreach($bonLivraison->products as $i => $product)
                <tr>
                    <td><input type="text" name="products[{{ $i }}][reference]" class="form-control" value="{{ $product->reference }}"></td>
                    <td><input type="text" name="products[{{ $i }}][designation]" class="form-control" value="{{ $product->designation }}"></td>
                    <td><input type="text" name="products[{{ $i }}][unite]" class="form-control" value="{{ $product->unite }}"></td>
                    <td><input type="number" name="products[{{ $i }}][quantite]" class="form-control" min="1" value="{{ $product->quantite }}"></td>
                    <td><input type="number" name="products[{{ $i }}][prix_unitaire]" class="form-control" step="0.01" min="0" value="{{ $product->prix_unitaire }}"></td>
                    <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <button type="button" class="btn btn-secondary mb-3" id="add-row">Ajouter un produit</button>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('bon_livraisons.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
<script>
    let rowIdx = {{ count($bonLivraison->products) }};
    document.getElementById('add-row').onclick = function() {
        const table = document.getElementById('products-table').getElementsByTagName('tbody')[0];
        const row = table.insertRow();
        row.innerHTML = `
            <td><input type="text" name="products[${rowIdx}][reference]" class="form-control"></td>
            <td><input type="text" name="products[${rowIdx}][designation]" class="form-control"></td>
            <td><input type="text" name="products[${rowIdx}][unite]" class="form-control"></td>
            <td><input type="number" name="products[${rowIdx}][quantite]" class="form-control" min="1" value="1"></td>
            <td><input type="number" name="products[${rowIdx}][prix_unitaire]" class="form-control" step="0.01" min="0"></td>
            <td><button type="button" class="btn btn-danger btn-sm remove-row">&times;</button></td>
        `;
        rowIdx++;
    };
    document.getElementById('products-table').addEventListener('click', function(e) {
        if (e.target.classList.contains('remove-row')) {
            const row = e.target.closest('tr');
            row.parentNode.removeChild(row);
        }
    });
    document.getElementById('products-table').addEventListener('input', function() {
        let total = 0;
        document.querySelectorAll('#products-table tbody tr').forEach(function(row) {
            const qty = parseFloat(row.querySelector('[name*="[quantite]"]').value) || 0;
            const price = parseFloat(row.querySelector('[name*="[prix_unitaire]"]').value) || 0;
            total += qty * price;
        });
        document.getElementById('total').value = total.toFixed(2);
    });
</script>
@endsection
