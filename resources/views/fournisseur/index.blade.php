@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-truck"></i> Liste des Fournisseurs
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('fournisseurs.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Fournisseur</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Nom</th>
                                    <th>Adresse</th>
                                    <th>Téléphone</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($fournisseurs as $fournisseur)
                                <tr>
                                    <td>{{ $fournisseur->id }}</td>
                                    <td>{{ $fournisseur->nom }}</td>
                                    <td>{{ $fournisseur->adresse }}</td>
                                    <td>{{ $fournisseur->telephone }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('fournisseurs.edit', $fournisseur) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('fournisseurs.destroy', $fournisseur) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce fournisseur ?')"><i class="bi bi-trash"></i></button>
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
