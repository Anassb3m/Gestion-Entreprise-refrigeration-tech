@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-cash-coin"></i> Liste des Encaissements Clients
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('encaissement_clients.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Encaissement</a>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nombre d'encaissements</h6>
                                    <h3 class="fw-bold">{{ $totalEncaissements }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Montant total encaissé</h6>
                                    <h3 class="fw-bold">{{ number_format($totalMontant, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Dernier encaissement</h6>
                                    @if($lastEncaissement)
                                        <div class="fw-bold">{{ $lastEncaissement->client->nom ?? '-' }}</div>
                                        <div class="small">{{ $lastEncaissement->date ? $lastEncaissement->date->format('d/m/Y') : '-' }}</div>
                                        <div class="fw-bold">{{ number_format($lastEncaissement->montant_debit, 2) }} DH</div>
                                    @else
                                        <div class="text-muted">Aucun</div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Client</th>
                                    <th>Catégorie Tier</th>
                                    <th>Numéro Chèque</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Facture Associée</th>
                                    <th>Montant Débit</th>
                                    <th>Encaissé Par</th>
                                    <th>Réglé</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($encaissements as $encaissement)
                                <tr>
                                    <td>{{ $encaissement->id }}</td>
                                    <td>{{ $encaissement->client->nom ?? '' }}</td>
                                    <td>{{ $encaissement->categorie_tier }}</td>
                                    <td>{{ $encaissement->numero_cheque }}</td>
                                    <td>{{ $encaissement->date ? $encaissement->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $encaissement->description }}</td>
                                    <td>{{ $encaissement->facture_associee }}</td>
                                    <td>{{ number_format($encaissement->montant_debit, 2) }}</td>
                                    <td>{{ $encaissement->encaisse_par }}</td>
                                    <td>
                                        @if($encaissement->regle)
                                            <span class="badge bg-success">Oui</span>
                                        @else
                                            <span class="badge bg-secondary">Non</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('encaissement_clients.edit', $encaissement) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('encaissement_clients.destroy', $encaissement) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet encaissement ?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($encaissements->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $encaissements->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
