@extends('layouts.app')

@section('content')
<div class="container document-page">
    <h1>Modifier le Bon de Commande</h1>
    <form action="{{ route('bon_commandes.update', $bonCommande) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="row mb-3">
            <div class="col-md-4">
                <label for="date" class="form-label">Date</label>
                <input type="date" class="form-control" id="date" name="date" value="{{ old('date', $bonCommande->date ? $bonCommande->date->format('Y-m-d') : '') }}" required>
            </div>
            <div class="col-md-4">
                <label for="nom_client" class="form-label">Nom du client</label>
                <input type="text" class="form-control" id="nom_client" name="nom_client" value="{{ old('nom_client', $bonCommande->nom_client) }}" required>
            </div>
            <div class="col-md-4">
                <label for="ice_client" class="form-label">ICE du client</label>
                <input type="text" class="form-control" id="ice_client" name="ice_client" value="{{ old('ice_client', $bonCommande->ice_client) }}" required>
            </div>
        </div>
        <div class="row mb-3">
            <div class="col-md-8">
                <label for="adresse_client" class="form-label">Adresse du client</label>
                <input type="text" class="form-control" id="adresse_client" name="adresse_client" value="{{ old('adresse_client', $bonCommande->adresse_client) }}" required>
            </div>
            <div class="col-md-4">
                <label for="trimestre_id" class="form-label">Trimestre</label>
                <select class="form-select" id="trimestre_id" name="trimestre_id" required>
                    <option value="">Sélectionner un trimestre</option>
                    @foreach($trimestres as $trimestre)
                        <option value="{{ $trimestre->id }}" {{ old('trimestre_id', $bonCommande->trimestre_id) == $trimestre->id ? 'selected' : '' }}>{{ $trimestre->nom }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <x-line-items :document="$bonCommande"/>
        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Enregistrer</button>
            <a href="{{ route('bon_commandes.index') }}" class="btn btn-secondary">Annuler</a>
        </div>
    </form>
</div>
@endsection
