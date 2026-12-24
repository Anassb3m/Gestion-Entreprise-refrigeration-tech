@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h1 class="h4">Activer votre accès</h1>
                    <p>{{ $user->username }} — {{ $organization->name }}</p>
                    <p>Nom d'utilisateur : <strong>{{ $user->username }}</strong></p>
                    <p>Ce lien expire le {{ $invitation->expires_at->format('d/m/Y H:i') }}.</p>

                    @if($errors->any())
                        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif

                    <form method="POST" action="{{ route('staff-invitations.accept', ['token' => request()->route('token')]) }}">
                        @csrf
                        <div class="mb-3">
                            <label for="password" class="form-label">Créer un mot de passe</label>
                            <input id="password" type="password" name="password" class="form-control" minlength="12" autocomplete="new-password" required>
                        </div>
                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">Confirmer le mot de passe</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" minlength="12" autocomplete="new-password" required>
                        </div>
                        <button class="btn btn-primary w-100" type="submit">Activer le compte</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
