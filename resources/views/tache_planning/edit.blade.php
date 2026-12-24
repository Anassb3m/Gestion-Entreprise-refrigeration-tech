@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="card legacy-panel">
        <header class="legacy-heading"><h1>Modifier la Tâche</h1></header>
        <div class="card-body bg-white">
            <form action="{{ route('tache_plannings.update', $tachePlanning) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" value="{{ $tachePlanning->date ? $tachePlanning->date->format('Y-m-d') : '' }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="client" class="form-label">Client</label>
                        <input type="text" class="form-control" id="client" name="client" value="{{ $tachePlanning->client }}" required>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="lieu" class="form-label">Lieu</label>
                        <input type="text" class="form-control" id="lieu" name="lieu" value="{{ $tachePlanning->lieu }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="employe_id" class="form-label">Technicien</label>
                        <select class="form-select" id="employe_id" name="employe_id" required>
                            <option value="">Sélectionner</option>
                            @foreach($employes as $employe)
                                <option value="{{ $employe->id }}" @if($tachePlanning->employe_id == $employe->id) selected @endif>{{ $employe->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label for="tache" class="form-label">Tâche</label>
                        <input type="text" class="form-control" id="tache" name="tache" value="{{ $tachePlanning->tache }}" required>
                    </div>
                    <div class="col-md-6">
                        <label for="statut" class="form-label">Statut</label>
                        <select class="form-select" id="statut" name="statut">
                            <option value="">Sélectionner</option>
                            <option value="En cours" @if($tachePlanning->statut == 'En cours') selected @endif>En cours</option>
                            <option value="Terminé" @if($tachePlanning->statut == 'Terminé') selected @endif>Terminé</option>
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 mt-2">Enregistrer</button>
            </form>
        </div>
    </div>
</div>

@endsection
