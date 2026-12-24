@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Ajouter un Article</h1></header>
                <div class="card-body bg-white">
                    <form action="{{ route('articles.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="designation" class="form-label">Désignation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="unite" class="form-label">Unité</label>
                            <input type="text" class="form-control" id="unite" name="unite" value="{{ old('unite') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prix_achat" class="form-label">Prix Achat</label>
                            <input type="number" step="0.01" class="form-control" id="prix_achat" name="prix_achat" value="{{ old('prix_achat') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prix_vente" class="form-label">Prix Vente</label>
                            <input type="number" step="0.01" class="form-control" id="prix_vente" name="prix_vente" value="{{ old('prix_vente') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" value="{{ old('quantite', 0) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="emplacement" class="form-label">Emplacement</label>
                            <input type="text" class="form-control" id="emplacement" name="emplacement" value="{{ old('emplacement') }}">
                        </div>
                        <div class="mb-3">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select class="form-select" id="fournisseur_id" name="fournisseur_id">
                                <option value="">Aucun</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id') == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <details class="auxiliary mb-3" @if($errors->has('reference')) open @endif>
                            <summary>Référence personnalisée (facultatif)</summary>
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence interne</label>
                            <input type="text" class="form-control" id="reference" name="reference" value="{{ old('reference') }}">
                        </div>
                        </details>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4">Enregistrer</button>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary px-4">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
