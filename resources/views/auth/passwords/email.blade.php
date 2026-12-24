@extends('layouts.app')
@section('content')
<form class="card p-4" method="POST" action="{{ route('password.email') }}">
    @csrf
    <h1 class="h4">Mot de passe oublié</h1>
    @if(session('status'))<p role="status">{{ session('status') }}</p>@endif
    <label class="form-label" for="email">Adresse de récupération</label>
    <input class="form-control mb-3" id="email" type="email" name="email" required>
    @error('email')<p role="alert">{{ $message }}</p>@enderror
    <button class="btn btn-primary">Recevoir un lien</button>
    <a class="mt-3" href="{{ route('login') }}">Retour à la connexion</a>
</form>
@endsection
