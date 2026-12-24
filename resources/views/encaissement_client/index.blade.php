@extends('layouts.app')
@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Encaissements Clients</h1></header>
                <div class="card-body bg-white">
                    <a href="{{ route('encaissement_clients.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter un Encaissement</a>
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
                                    <th>Client</th>
                                    <th>Date</th>
                                    <th>Montant Débit</th>
                                    <th>Réglé</th>
                                    <th>Détails</th><th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($encaissements as $encaissement)
                                <tr>
                                    <td>{{ $encaissement->client->nom ?? '' }}</td>
                                    <td>{{ $encaissement->date ? $encaissement->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ number_format($encaissement->montant_debit, 2) }}</td>
                                    <td>
                                        @if($encaissement->regle)
                                            <span class="badge bg-success">Oui</span>
                                        @else
                                            <span class="badge bg-secondary">Non</span>
                                        @endif
                                    </td>
                                    <td><details class="auxiliary"><summary>Afficher</summary>
                            <div><b>Catégorie Tier</b> · {{ $encaissement->categorie_tier }}</div>
                            <div><b>Numéro Chèque</b> · {{ $encaissement->numero_cheque }}</div>
                            <div><b>Description</b> · {{ $encaissement->description }}</div>
                            <div><b>Facture Associée</b> · {{ $encaissement->facture_associee }}</div>
                            <div><b>Encaissé Par</b> · {{ $encaissement->encaisse_par }}</div>
                        </details></td>
                        <td class="text-end">
                                @if($encaissement->facture_id)
                                    <a class="btn btn-outline-primary" href="{{ route('factures.show',$encaissement->facture_id) }}">Facture</a>
                                @else
                                        <a href="{{ route('encaissement_clients.edit', $encaissement) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('encaissement_clients.destroy', $encaissement) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet encaissement ?')">Supprimer</button>
                                        </form>
                                @endif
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
@endsection
