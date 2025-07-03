@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier l'Article
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('articles.update', $article) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="reference" class="form-label">Référence</label>
                            <input type="text" class="form-control" id="reference" name="reference" value="{{ old('reference', $article->reference) }}" required>
                        </div>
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
                            <label for="fournisseur_id" class="form-label">Fournisseur (relation)</label>
                            <select class="form-select" id="fournisseur_id" name="fournisseur_id">
                                <option value="">Aucun</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $article->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('articles.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
