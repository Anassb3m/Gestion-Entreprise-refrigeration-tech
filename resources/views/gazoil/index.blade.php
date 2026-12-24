@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Carburant</h1></header>
                <div class="card-body bg-white">
                    <a href="{{ route('gazoils.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter une dépense</a>
                    <div class="row mb-4">
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Dépenses de carburant</h6>
                                    <h3 class="fw-bold">{{ number_format($totalGazoil, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Dépenses du mois</h6>
                                    <h3 class="fw-bold">{{ number_format($totalGazoilMonth, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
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
                                    <td>{{ $gazoil->date ? $gazoil->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $gazoil->numero }}</td>
                                    <td>{{ number_format($gazoil->montant, 2) }}</td>
                                    <td>{{ $gazoil->vehicule }}</td>
                                    <td>{{ $gazoil->remarque }}</td>
                                    <td>{{ $gazoil->employe ? $gazoil->employe->nom : '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('gazoils.edit', $gazoil) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('gazoils.destroy', $gazoil) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce gazoil ?')">Supprimer</button>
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

@endsection
