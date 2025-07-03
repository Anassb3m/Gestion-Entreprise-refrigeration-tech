@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier l'Encaissement Client
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('encaissement_clients.update', $encaissementClient) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="client_id" class="form-label">Client</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Sélectionner un client</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $encaissementClient->client_id) == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="categorie_tier" class="form-label">Catégorie Tier</label>
                            <input type="text" class="form-control" id="categorie_tier" name="categorie_tier" value="{{ old('categorie_tier', $encaissementClient->categorie_tier) }}">
                        </div>
                        <div class="mb-3">
                            <label for="numero_cheque" class="form-label">Numéro Chèque</label>
                            <input type="text" class="form-control" id="numero_cheque" name="numero_cheque" value="{{ old('numero_cheque', $encaissementClient->numero_cheque) }}">
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $encaissementClient->date ? $encaissementClient->date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ old('description', $encaissementClient->description) }}">
                        </div>
                        <div class="mb-3">
                            <label for="facture_associee" class="form-label">Facture Associée</label>
                            <input type="text" class="form-control" id="facture_associee" name="facture_associee" value="{{ old('facture_associee', $encaissementClient->facture_associee) }}">
                        </div>
                        <div class="mb-3">
                            <label for="montant_debit" class="form-label">Montant Débit</label>
                            <input type="number" step="0.01" class="form-control" id="montant_debit" name="montant_debit" value="{{ old('montant_debit', $encaissementClient->montant_debit) }}">
                        </div>
                        <div class="mb-3">
                            <label for="encaisse_par" class="form-label">Encaissé Par</label>
                            <input type="text" class="form-control" id="encaisse_par" name="encaisse_par" value="{{ old('encaisse_par', $encaissementClient->encaisse_par) }}">
                        </div>
                        <div class="mb-3">
                            <label for="regle" class="form-label">Réglé</label>
                            <select class="form-select" id="regle" name="regle">
                                <option value="0" {{ old('regle', $encaissementClient->regle) == '0' ? 'selected' : '' }}>Non</option>
                                <option value="1" {{ old('regle', $encaissementClient->regle) == '1' ? 'selected' : '' }}>Oui</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('encaissement_clients.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
