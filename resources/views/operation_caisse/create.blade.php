@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Ajouter une Opération de Caisse</h1></header>
                <div class="card-body bg-white">
                    <form action="{{ route('operation_caisses.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date') }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <input type="text" class="form-control" id="description" name="description" value="{{ old('description') }}">
                        </div>
                        <div class="mb-3">
                            <label for="type" class="form-label">Type</label>
                            <select class="form-select" id="type" name="type" required>
                                <option value="">Sélectionner un type</option>
                                <option value="encaissement" {{ old('type') === 'encaissement' ? 'selected' : '' }}>Encaissement</option>
                                <option value="decaissement" {{ old('type') === 'decaissement' ? 'selected' : '' }}>Décaissement</option>
                                @if(old('type') === 'décaissement')
                                    <option value="décaissement" selected>Décaissement</option>
                                @endif
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="montant" class="form-label">Montant</label>
                            <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="{{ old('montant') }}">
                        </div>
                        <div class="mb-3">
                            <label for="mode_paiement" class="form-label">Mode Paiement</label>
                            <input type="text" class="form-control" id="mode_paiement" name="mode_paiement" value="{{ old('mode_paiement') }}">
                        </div>
                        <div class="mb-3">
                            <label for="categorie" class="form-label">Catégorie</label>
                            <input type="text" class="form-control" id="categorie" name="categorie" value="{{ old('categorie') }}">
                        </div>
                        <div class="mb-3">
                            <label for="responsable" class="form-label">Responsable</label>
                            <input type="text" class="form-control" id="responsable" name="responsable" value="{{ old('responsable') }}">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4">Enregistrer</button>
                            <a href="{{ route('operation_caisses.index') }}" class="btn btn-secondary px-4">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
