@extends('layouts.app')

@section('title', 'Créer votre espace')

@section('content')
<div class="card border-0">
    <div class="card-body p-4 p-md-5">
        <div class="app-eyebrow">Démarrer</div>
        <h1 class="h3 fw-bold mb-2">Créez votre espace entreprise</h1>
        <p class="text-muted mb-4">Centralisez vos clients, équipements et interventions.</p>

        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('organizations.register.store') }}">
            @csrf
            <label class="form-label" for="email">Adresse de récupération (facultatif)</label>
            <input type="email" class="form-control mb-3" name="email" id="email" value="{{ old('email') }}">
            <div class="mb-3">
                <label for="organization_name" class="form-label">Nom de l’entreprise</label>
                <input id="organization_name" type="text" name="organization_name" class="form-control" value="{{ old('organization_name') }}" autocomplete="organization" required maxlength="120">
            </div>
            <div class="mb-3">
                <label for="username" class="form-label">Votre nom d’utilisateur</label>
                <input id="username" type="text" name="username" class="form-control" value="{{ old('username') }}" autocomplete="username" required>
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" type="password" name="password" class="form-control" autocomplete="new-password" required>
            </div>
            <div class="mb-4">
                <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" autocomplete="new-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Créer mon espace</button>
        </form>

        <div class="text-center small text-muted mt-4">
            Vous avez déjà un accès ? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none">Se connecter</a>
        </div>
    </div>
</div>
@endsection
