@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Modifier la Réparation</h1>
    <form action="{{ route('reparations.update', $reparation) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label for="date" class="form-label">Date</label>
            <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $reparation->date ? $reparation->date->format('Y-m-d') : '') }}" required>
        </div>
        <div class="mb-3">
            <label for="operation" class="form-label">Opération</label>
            <input type="text" class="form-control" id="operation" name="operation" value="{{ old('operation', $reparation->operation) }}">
        </div>
        <div class="mb-3">
            <label for="technicien" class="form-label">Technicien</label>
            <input type="text" class="form-control" id="technicien" name="technicien" value="{{ old('technicien', $reparation->technicien) }}">
        </div>
        <div class="mb-3">
            <label for="debit" class="form-label">Débit</label>
            <input type="number" step="0.01" class="form-control" id="debit" name="debit" value="{{ old('debit', $reparation->debit) }}">
        </div>
        <div class="mb-3">
            <label for="credit" class="form-label">Crédit</label>
            <input type="number" step="0.01" class="form-control" id="credit" name="credit" value="{{ old('credit', $reparation->credit) }}">
        </div>
        <div class="mb-3">
            <label for="employe_id" class="form-label">Employé</label>
            <select class="form-select" id="employe_id" name="employe_id" required>
                <option value="">Sélectionner un employé</option>
                @foreach($employes as $employe)
                    <option value="{{ $employe->id }}" {{ old('employe_id', $reparation->employe_id) == $employe->id ? 'selected' : '' }}>{{ $employe->nom }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn btn-success">Mettre à jour</button>
        <a href="{{ route('reparations.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>
@endsection
