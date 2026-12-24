@extends('layouts.app')

@section('title', 'Connexion')

@section('content')
<div class="card border-0">
    <div class="card-body p-4 p-md-5">
        <div class="app-eyebrow">Espace professionnel</div>
        <h1 class="h3 fw-bold mb-2">Ravi de vous revoir</h1>
        <p class="text-muted mb-4">Connectez-vous pour retrouver les interventions de votre équipe.</p>

        @if(session('success'))
            <div class="alert alert-success" role="status">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger" role="alert">
                <ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}">
            @csrf
            <div class="mb-3">
                <label for="username" class="form-label">Nom d’utilisateur</label>
                <input id="username" type="text" name="username" class="form-control" value="{{ old('username', session('username')) }}" autocomplete="username" autofocus required>
            </div>
            <div class="mb-4">
                <label for="password" class="form-label">Mot de passe</label>
                <input id="password" type="password" name="password" class="form-control" autocomplete="current-password" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Se connecter</button>
        </form>

        @if(config('demo.hosted'))
            <p class="small text-muted mt-4">Démonstration privée · Utilisez uniquement des données fictives. Les modifications sont temporaires.</p>
        @else
        <div class="text-center small text-muted mt-4">
            <a href="{{ route('password.request') }}">Mot de passe oublié ?</a><br>
            Vous lancez votre activité ?
            <a href="{{ route('organizations.register') }}" class="fw-semibold text-decoration-none">Créer un espace entreprise</a>
        </div>
        @endif
    </div>
</div>
@endsection
