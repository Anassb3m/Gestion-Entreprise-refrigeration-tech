@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow border-0 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
            <i class="bi bi-plus-circle"></i> Ajouter une Tâche
        </div>
        <div class="card-body bg-light">
            <form action="{{ route('tache_plannings.store') }}" method="POST">
                @csrf
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required>
                    </div>
                    <div class="col-md-6">
                        <label for="client" class="form-label">Client</label>
                        <input type="text" class="form-control" id="client" name="client" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="lieu" class="form-label">Lieu</label>
                        <input type="text" class="form-control" id="lieu" name="lieu" required>
                    </div>
                    <div class="col-md-6">
                        <label for="employe_id" class="form-label">Technicien</label>
                        <select class="form-select" id="employe_id" name="employe_id" required>
                            <option value="">Sélectionner</option>
                            @foreach($employes as $employe)
                                <option value="{{ $employe->id }}">{{ $employe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tache" class="form-label">Tâche</label>
                        <input type="text" class="form-control" id="tache" name="tache" required>
                    </div>
                    <div class="col-md-6">
                        <label for="statut" class="form-label">Statut</label>
                        <select class="form-select" id="statut" name="statut">
                            <option value="">Sélectionner</option>
                            <option value="En cours">En cours</option>
                            <option value="Terminé">Terminé</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2"><i class="bi bi-save"></i> Enregistrer</button>
            </form>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
