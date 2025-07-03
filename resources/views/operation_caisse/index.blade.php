@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-cash-stack"></i> Liste des Opérations de Caisse
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('operation_caisses.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter une Opération</a>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nombre d'opérations</h6>
                                    <h3 class="fw-bold">{{ $totalOperations }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Encaissement</h6>
                                    <h3 class="fw-bold">{{ number_format($totalEncaissement, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Décaissement</h6>
                                    <h3 class="fw-bold">{{ number_format($totalDecaissement, 2) }} DH</h3>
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
                                    <th>Description</th>
                                    <th>Type</th>
                                    <th>Montant</th>
                                    <th>Mode Paiement</th>
                                    <th>Catégorie</th>
                                    <th>Responsable</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($operations as $operation)
                                <tr>
                                    <td>{{ $operation->id }}</td>
                                    <td>
                                        @if($operation->date && strlen($operation->date) === 10 && strpos($operation->date, '-') !== false)
                                            {{ $operation->date }}
                                        @elseif($operation->date instanceof \Carbon\Carbon)
                                            {{ $operation->date->format('Y-m-d') }}
                                        @else
                                            {{ '' }}
                                        @endif
                                    </td>
                                    <td>{{ $operation->description }}</td>
                                    <td>{{ $operation->type }}</td>
                                    <td>{{ number_format($operation->montant, 2) }}</td>
                                    <td>{{ $operation->mode_paiement }}</td>
                                    <td>{{ $operation->categorie }}</td>
                                    <td>{{ $operation->responsable }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('operation_caisses.edit', $operation) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('operation_caisses.destroy', $operation) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette opération ?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($operations->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $operations->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
