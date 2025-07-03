@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-tools"></i> Liste des Réparations
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('reparations.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter une Réparation</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Employé</th>
                                    <th>Opération</th>
                                    <th>Technicien</th>
                                    <th>Date</th>
                                    <th>Débit</th>
                                    <th>Crédit</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparations as $reparation)
                                <tr>
                                    <td>{{ $reparation->id }}</td>
                                    <td>{{ $reparation->employe->nom ?? '' }}</td>
                                    <td>{{ $reparation->operation }}</td>
                                    <td>{{ $reparation->technicien }}</td>
                                    <td>{{ $reparation->date ? $reparation->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $reparation->debit }}</td>
                                    <td>{{ $reparation->credit }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette réparation ?')"><i class="bi bi-trash"></i></button>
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
