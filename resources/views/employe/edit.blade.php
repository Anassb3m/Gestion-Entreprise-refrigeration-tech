@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow border-0 animate__animated animate__fadeInDown">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-pencil-square"></i> Modifier l'Employé
                </div>
                <div class="card-body bg-light">
                    <form action="{{ route('employes.update', $employe) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $employe->nom) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="prenom" class="form-label">Prénom</label>
                            <input type="text" class="form-control" id="prenom" name="prenom" value="{{ old('prenom', $employe->prenom) }}" required>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email', $employe->email) }}">
                        </div>
                        <div class="mb-3">
                            <label for="telephone" class="form-label">Téléphone</label>
                            <input type="text" class="form-control" id="telephone" name="telephone" value="{{ old('telephone', $employe->telephone) }}">
                        </div>
                        <div class="mb-3">
                            <label for="fonction" class="form-label">Fonction</label>
                            <input type="text" class="form-control" id="fonction" name="fonction" value="{{ old('fonction', $employe->fonction) }}">
                        </div>
                        <div class="mb-3">
                            <label for="salaire" class="form-label">Salaire</label>
                            <input type="number" step="0.01" class="form-control" id="salaire" name="salaire" value="{{ old('salaire', $employe->salaire) }}">
                        </div>
                        <div class="mb-3">
                            <label for="salaire_jour" class="form-label">Salaire/Jour</label>
                            <input type="number" step="0.01" class="form-control" id="salaire_jour" name="salaire_jour" value="{{ old('salaire_jour', $employe->salaire_jour) }}">
                        </div>
                        <div class="mb-3">
                            <label for="voiture" class="form-label">Voiture</label>
                            <input type="text" class="form-control" id="voiture" name="voiture" value="{{ old('voiture', $employe->voiture) }}">
                        </div>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4"><i class="bi bi-check-circle"></i> Mettre à jour</button>
                            <a href="{{ route('employes.index') }}" class="btn btn-secondary px-4"><i class="bi bi-x-circle"></i> Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
