@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Ajouter un Employé</h1></header>
                <div class="card-body bg-white">
                    <form action="{{ route('employes.store') }}" method="POST">
                        @csrf
                        <div class="mb-3">
                            <label for="nom" class="form-label">Nom complet</label>
                            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom') }}" required>
                        </div>
                        @unless(config('demo.hosted'))
                        <div class="mb-3">
                            <label for="email" class="form-label">Email d'invitation (facultatif)</label>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}">
                            <div class="form-text">Un lien d'activation sera envoyé pour créer un accès technicien.</div>
                            @error('email')<div class="text-danger">{{ $message }}</div>@enderror
                        </div>
                        @endunless
                        <div class="mb-3">
                            <label for="fonction" class="form-label">Fonction</label>
                            <input type="text" class="form-control" id="fonction" name="fonction" value="{{ old('fonction') }}">
                        </div>
                        <details class="auxiliary mb-3" @if($errors->hasAny(['salaire','salaire_jour','voiture'])) open @endif>
                            <summary>Rémunération et véhicule</summary>
                        <div class="mb-3">
                            <label for="salaire" class="form-label">Salaire</label>
                            <input type="number" step="0.01" class="form-control" id="salaire" name="salaire" value="{{ old('salaire') }}">
                        </div>
                        <div class="mb-3">
                            <label for="salaire_jour" class="form-label">Salaire/Jour</label>
                            <input type="number" step="0.01" class="form-control" id="salaire_jour" name="salaire_jour" value="{{ old('salaire_jour') }}">
                        </div>
                        <div class="mb-3">
                            <label for="voiture" class="form-label">Voiture</label>
                            <input type="text" class="form-control" id="voiture" name="voiture" value="{{ old('voiture') }}">
                        </div>
                        </details>
                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-success px-4">Enregistrer</button>
                            <a href="{{ route('employes.index') }}" class="btn btn-secondary px-4">Annuler</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
