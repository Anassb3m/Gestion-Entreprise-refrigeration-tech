@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Employés</h1></header>
                <div class="card-body bg-white">
                    @if(session('success'))
                        <div class="alert alert-success">{{ session('success') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                    @endif
                    <a href="{{ route('employes.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter un Employé</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Nom</th>
                                    <th>Accès</th>
                                    <th>Fonction</th>
                                    <th>Informations</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($employes as $employe)
                                <tr>
                                    <td>{{ $employe->nom }}</td>
                                    <td>
                                        @if($employe->user?->trashed())
                                            <span class="badge text-bg-secondary">Désactivé</span>
                                        @elseif($employe->user?->password_set_at)
                                            <span class="badge text-bg-success">Actif</span>
                                            <div class="small">{{ $employe->user->email }}</div>
                                            <div class="small text-muted">{{ $employe->user->username }}</div>
                                        @elseif(config('demo.hosted'))
                                            <span class="text-muted">Sans accès</span>
                                        @elseif($employe->user)
                                            <span class="badge text-bg-warning">Invitation en attente</span>
                                            <div class="small">{{ $employe->user->email }}</div>
                                            <form action="{{ route('employes.invite', $employe) }}" method="POST" class="mt-1">
                                                @csrf
                                                <input type="hidden" name="email" value="{{ $employe->user->email }}">
                                                <button type="submit" class="btn btn-outline-primary btn-sm">Renvoyer</button>
                                            </form>
                                        @else
                                            <form action="{{ route('employes.invite', $employe) }}" method="POST">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="email" name="email" class="form-control" placeholder="technicien@entreprise.ma" required>
                                                    <button type="submit" class="btn btn-outline-primary">Inviter</button>
                                                </div>
                                            </form>
                                        @endif
                                    </td>
                                    <td>{{ $employe->fonction }}</td>
                                    <td>
                                        <details class="auxiliary">
                                            <summary>Détails</summary>
                                            <div>Salaire · {{ $employe->salaire ?? '—' }}</div>
                                            <div>Par jour · {{ $employe->salaire_jour ?? '—' }}</div>
                                            <div>Véhicule · {{ $employe->voiture ?: '—' }}</div>
                                        </details>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('employes.edit', $employe) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('employes.destroy', $employe) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet employé ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
