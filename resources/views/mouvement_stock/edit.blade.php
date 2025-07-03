@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier le Mouvement de Stock
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('mouvement_stocks.update', $mouvementStock) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $mouvementStock->date ? $mouvementStock->date->format('Y-m-d') : '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="type_operation" class="form-label">Type Opération</label>
                            <select class="form-select" id="type_operation" name="type_operation" required>
                                <option value="">Sélectionner</option>
                                <option value="entree" {{ old('type_operation', $mouvementStock->type_operation) == 'entree' ? 'selected' : '' }}>Entrée</option>
                                <option value="sortie" {{ old('type_operation', $mouvementStock->type_operation) == 'sortie' ? 'selected' : '' }}>Sortie</option>
                                <option value="retour" {{ old('type_operation', $mouvementStock->type_operation) == 'retour' ? 'selected' : '' }}>Retour</option>
                                <option value="verification" {{ old('type_operation', $mouvementStock->type_operation) == 'verification' ? 'selected' : '' }}>Vérification</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="article_id" class="form-label">Article</label>
                            <select class="form-select" id="article_id" name="article_id">
                                <option value="">Sélectionner un article</option>
                                @foreach($articles as $article)
                                    <option value="{{ $article->id }}" {{ old('article_id', $mouvementStock->article_id) == $article->id ? 'selected' : '' }}>{{ $article->designation }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="responsable" class="form-label">Responsable</label>
                            <input type="text" class="form-control" id="responsable" name="responsable" value="{{ old('responsable', $mouvementStock->responsable) }}">
                        </div>
                        <div class="mb-3">
                            <label for="entree" class="form-label">Entrée</label>
                            <input type="number" class="form-control" id="entree" name="entree" value="{{ old('entree', $mouvementStock->entree) }}">
                        </div>
                        <div class="mb-3">
                            <label for="sortie" class="form-label">Sortie</label>
                            <input type="number" class="form-control" id="sortie" name="sortie" value="{{ old('sortie', $mouvementStock->sortie) }}">
                        </div>
                        <div class="mb-3">
                            <label for="fournisseur_id" class="form-label">Fournisseur</label>
                            <select class="form-select" id="fournisseur_id" name="fournisseur_id" required>
                                <option value="">Sélectionner un fournisseur</option>
                                @foreach($fournisseurs as $fournisseur)
                                    <option value="{{ $fournisseur->id }}" {{ old('fournisseur_id', $mouvementStock->fournisseur_id) == $fournisseur->id ? 'selected' : '' }}>{{ $fournisseur->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="client_id" class="form-label">Client</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $mouvementStock->client_id) == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville</label>
                            <input type="text" class="form-control" id="ville" name="ville" value="{{ old('ville', $mouvementStock->ville) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="numero_rapport" class="form-label">Numéro Rapport</label>
                            <input type="text" class="form-control" id="numero_rapport" name="numero_rapport" value="{{ old('numero_rapport', $mouvementStock->numero_rapport) }}">
                        </div>
                        <div class="mb-3">
                            <label for="prix_achat" class="form-label">Prix Achat</label>
                            <input type="number" step="0.01" class="form-control" id="prix_achat" name="prix_achat" value="{{ old('prix_achat', $mouvementStock->prix_achat) }}">
                        </div>
                        <div class="mb-3">
                            <label for="prix_vente" class="form-label">Prix Vente</label>
                            <input type="number" step="0.01" class="form-control" id="prix_vente" name="prix_vente" value="{{ old('prix_vente', $mouvementStock->prix_vente) }}">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('mouvement_stocks.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
