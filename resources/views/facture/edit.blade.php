@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier la Facture
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('factures.update', $facture) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="trimestre_id" class="form-label">Trimestre</label>
                            <select class="form-select" id="trimestre_id" name="trimestre_id" required>
                                <option value="">Sélectionner</option>
                                @foreach($trimestres as $trimestre)
                                    <option value="{{ $trimestre->id }}" {{ old('trimestre_id', $facture->trimestre_id) == $trimestre->id ? 'selected' : '' }}>{{ $trimestre->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $facture->date ? $facture->date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="client_id" class="form-label">Client</label>
                            <select class="form-select" id="client_id" name="client_id" required>
                                <option value="">Sélectionner</option>
                                @foreach($clients as $client)
                                    <option value="{{ $client->id }}" {{ old('client_id', $facture->client_id) == $client->id ? 'selected' : '' }}>{{ $client->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="numero_facture" class="form-label">Numéro Facture</label>
                            <input type="text" class="form-control" id="numero_facture" name="numero_facture" value="{{ old('numero_facture', $facture->numero_facture) }}">
                        </div>
                        <div class="mb-3">
                            <label for="montant" class="form-label">Montant</label>
                            <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="{{ old('montant', $facture->montant) }}">
                        </div>
                        <div class="mb-3">
                            <label for="accuse" class="form-label">Accusé</label>
                            <input type="text" class="form-control" id="accuse" name="accuse" value="{{ old('accuse', $facture->accuse) }}">
                        </div>
                        <div class="mb-3">
                            <label for="reglement" class="form-label">Règlement</label>
                            <input type="text" class="form-control" id="reglement" name="reglement" value="{{ old('reglement', $facture->reglement) }}">
                        </div>
                        <div class="mb-3">
                            <label for="mode_paiement" class="form-label">Mode Paiement</label>
                            <input type="text" class="form-control" id="mode_paiement" name="mode_paiement" value="{{ old('mode_paiement', $facture->mode_paiement) }}">
                        </div>
                        <div class="mb-3">
                            <label for="selon" class="form-label">Selon</label>
                            <input type="text" class="form-control" id="selon" name="selon" value="{{ old('selon', $facture->selon) }}">
                        </div>
                        <div class="mb-3">
                            <label for="donneur_de_fac" class="form-label">Donneur de Fac</label>
                            <input type="text" class="form-control" id="donneur_de_fac" name="donneur_de_fac" value="{{ old('donneur_de_fac', $facture->donneur_de_fac) }}">
                        </div>
                        <div class="mb-3">
                            <label for="date_fac" class="form-label">Date Fac</label>
                            <input type="date" class="form-control" id="date_fac" name="date_fac" value="{{ old('date_fac', $facture->date_fac ? $facture->date_fac->format('Y-m-d') : '') }}">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('factures.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
