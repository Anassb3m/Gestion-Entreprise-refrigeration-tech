@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-fuel-pump"></i> Liste des Gazoils
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('gazoils.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Gazoil</a>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Gazoil Consommé</h6>
                                    <h3 class="fw-bold">{{ number_format($totalGazoil, 2) }} L</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Consommé ce mois</h6>
                                    <h3 class="fw-bold">{{ number_format($totalGazoilMonth, 2) }} L</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Date</th>
                                    <th>Numéro</th>
                                    <th>Montant</th>
                                    <th>Véhicule</th>
                                    <th>Remarque</th>
                                    <th>Employé</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($gazoils as $gazoil)
                                <tr>
                                    <td>{{ $gazoil->id }}</td>
                                    <td>{{ $gazoil->date ? $gazoil->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $gazoil->numero }}</td>
                                    <td>{{ number_format($gazoil->montant, 2) }}</td>
                                    <td>{{ $gazoil->vehicule }}</td>
                                    <td>{{ $gazoil->remarque }}</td>
                                    <td>{{ $gazoil->employe ? $gazoil->employe->nom : '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('gazoils.edit', $gazoil) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('gazoils.destroy', $gazoil) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce gazoil ?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($gazoils->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $gazoils->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
