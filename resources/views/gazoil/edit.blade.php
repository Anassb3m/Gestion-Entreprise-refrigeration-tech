@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier le Gazoil
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('gazoils.update', $gazoil) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="date" class="form-label">Date</label>
                            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $gazoil->date ? $gazoil->date->format('Y-m-d') : '') }}">
                        </div>
                        <div class="mb-3">
                            <label for="numero" class="form-label">Numéro</label>
                            <input type="text" class="form-control" id="numero" name="numero" value="{{ old('numero', $gazoil->numero) }}">
                        </div>
                        <div class="mb-3">
                            <label for="montant" class="form-label">Montant</label>
                            <input type="number" step="0.01" class="form-control" id="montant" name="montant" value="{{ old('montant', $gazoil->montant) }}">
                        </div>

                        <div class="mb-3">
                            <label for="vehicule" class="form-label">Véhicule</label>
                            <input type="text" class="form-control" id="vehicule" name="vehicule" value="{{ old('vehicule', $gazoil->vehicule) }}">
                        </div>
                        <div class="mb-3">
                            <label for="remarque" class="form-label">Remarque</label>
                            <input type="text" class="form-control" id="remarque" name="remarque" value="{{ old('remarque', $gazoil->remarque) }}">
                        </div>
                        <div class="mb-3">
                            <label for="employe_id" class="form-label">Employé</label>
                            <select class="form-select" id="employe_id" name="employe_id" required>
                                <option value="">Sélectionner</option>
                                @foreach($employes as $employe)
                                    <option value="{{ $employe->id }}" {{ old('employe_id', $gazoil->employe_id) == $employe->id ? 'selected' : '' }}>{{ $employe->nom }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('gazoils.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
