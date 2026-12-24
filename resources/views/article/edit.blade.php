@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Modifier l'Article</h1></header>
                <div class="card-body bg-white">
                    <form action="{{ route('articles.update', $article) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="designation" class="form-label">Désignation</label>
                            <input type="text" class="form-control" id="designation" name="designation" value="{{ old('designation', $article->designation) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="unite" class="form-label">Unité</label>
                            <input type="text" class="form-control" id="unite" name="unite" value="{{ old('unite', $article->unite) }}">
                        </div>
                        <div class="mb-3">
                            <label for="prix_achat" class="form-label">Prix Achat</label>
                            <input type="number" step="0.01" class="form-control" id="prix_achat" name="prix_achat" value="{{ old('prix_achat', $article->prix_achat) }}">
                        </div>
                        <div class="mb-3">
                            <label for="prix_vente" class="form-label">Prix Vente</label>
                            <input type="number" step="0.01" class="form-control" id="prix_vente" name="prix_vente" value="{{ old('prix_vente', $article->prix_vente) }}">
                        </div>
                        <div class="mb-3">
                            <label for="quantite" class="form-label">Quantité</label>
                            <input type="number" class="form-control" id="quantite" name="quantite" value="{{ old('quantite', $article->quantite) }}">
                        </div>
                        <div class="mb-3">
                            <label for="emplacement" class="form-label">Emplacement</label>
                            <input type="text" class="form-control" id="emplacement" name="emplacement" value="{{ old('emplacement', $article->emplacement) }}">
                        </div>
                        <div class="mb-3">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select class="form-select" id="fournisseur_id" name="fournisseur_id">
                                <option value="">Aucun</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $article->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <details class="auxiliary mb-3" @if($errors->has('reference')) open @endif>
                            <summary>Référence personnalisée (facultatif)</summary>
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence interne</label>
                            <input type="text" class="form-control" id="reference" name="reference" value="{{ old('reference', $article->reference) }}">
                        </div>
                        </details>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4">Mettre à jour</button>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary px-4">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
