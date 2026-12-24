@extends('layouts.app')
@section('content')
<form class="card p-4" method="POST" action="{{ route('password.update') }}">
    @csrf
    <h1 class="h4">Nouveau mot de passe</h1>
    @foreach($errors->all() as $error)<p role="alert">{{ $error }}</p>@endforeach
    <input type="hidden" name="token" value="{{ $token }}">
    <label class="form-label">E-mail<input class="form-control" type="email" name="email" required value="{{ $email }}"></label>
    <label class="form-label">Mot de passe (12 caractères minimum)<input class="form-control" type="password" name="password" required minlength="12" autocomplete="new-password"></label>
    <label class="form-label">Confirmer le mot de passe<input class="form-control" type="password" name="password_confirmation" required minlength="12" autocomplete="new-password"></label>
    <button class="btn btn-primary mt-2">Enregistrer</button>
</form>
@endsection
