@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier le Chèque
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('cheques.update', $cheque) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="numero" class="form-label">Numéro</label>
                            <input type="text" class="form-control" id="numero" name="numero" value="{{ old('numero', $cheque->numero) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $cheque->date ? $cheque->date->format('Y-m-d') : '') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ old('description', $cheque->description) }}">
                        </div>
                        <div class="mb-3">
                            <label for="facture" class="form-label">Facture</label>
                            <input type="text" class="form-control" id="facture" name="facture" value="{{ old('facture', $cheque->facture) }}">
                        </div>
                        <div class="mb-3">
                            <label for="beneficiere" class="form-label">Bénéficiaire</label>
                            <input type="text" class="form-control" id="beneficiere" name="beneficiere" value="{{ old('beneficiere', $cheque->beneficiere) }}">
                        </div>
                        <div class="mb-3">
                            <label for="montant_debit" class="form-label">Montant Débit</label>
                            <input type="number" step="0.01" class="form-control" id="montant_debit" name="montant_debit" value="{{ old('montant_debit', $cheque->montant_debit) }}">
                        </div>
                        <div class="mb-3">
                            <label for="montant_credite" class="form-label">Montant Crédité</label>
                            <input type="number" step="0.01" class="form-control" id="montant_credite" name="montant_credite" value="{{ old('montant_credite', $cheque->montant_credite) }}">
                        </div>
                        <div class="mb-3">
                            <label for="encaisse_le" class="form-label">Encaissé le</label>
                            <input type="date" class="form-control" id="encaisse_le" name="encaisse_le" value="{{ old('encaisse_le', $cheque->encaisse_le ? $cheque->encaisse_le->format('Y-m-d') : '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="regle" class="form-label">Réglé</label>
                            <select class="form-select" id="regle" name="regle">
                                <option value="0" {{ old('regle', $cheque->regle) == '0' ? 'selected' : '' }}>Non</option>
                                <option value="1" {{ old('regle', $cheque->regle) == '1' ? 'selected' : '' }}>Oui</option>
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('cheques.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
