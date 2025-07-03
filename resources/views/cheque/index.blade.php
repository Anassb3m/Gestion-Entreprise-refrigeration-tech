@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-cash-coin"></i> Liste des Chèques
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('cheques.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Chèque</a>
                    <div class="row mb-4">
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nombre de chèques</h6>
                                    <h3 class="fw-bold">{{ $totalCheques }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Débit</h6>
                                    <h3 class="fw-bold">{{ number_format($totalDebit, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Total Crédité</h6>
                                    <h3 class="fw-bold">{{ number_format($totalCredit, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Prochain chèque à régler</h6>
                                    @if($nextCheque)
                                        <div class="fw-bold">{{ $nextCheque->numero }}</div>
                                        <div class="small">{{ $nextCheque->date ? $nextCheque->date->format('d/m/Y') : '-' }}</div>
                                        <div class="small">{{ $nextCheque->client->nom ?? '-' }}</div>
                                        <div class="fw-bold">{{ number_format($nextCheque->montant_debit, 2) }} DH</div>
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
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Facture</th>
                                    <th>Bénéficiaire</th>
                                    <th>Montant Débit</th>
                                    <th>Montant Crédité</th>
                                    <th>Encaissé le</th>
                                    <th>Réglé</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cheques as $cheque)
                                <tr>
                                    <td>{{ $cheque->id }}</td>
                                    <td>{{ $cheque->numero }}</td>
                                    <td>{{ $cheque->date ? $cheque->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $cheque->description }}</td>
                                    <td>{{ $cheque->facture }}</td>
                                    <td>{{ $cheque->beneficiere }}</td>
                                    <td>{{ number_format($cheque->montant_debit, 2) }}</td>
                                    <td>{{ number_format($cheque->montant_credite, 2) }}</td>
                                    <td>{{ $cheque->encaisse_le ? $cheque->encaisse_le->format('Y-m-d') : '' }}</td>
                                    <td>
                                        @if($cheque->regle)
                                            <span class="badge bg-success">Oui</span>
                                        @else
                                            <span class="badge bg-secondary">Non</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('cheques.edit', $cheque) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('cheques.destroy', $cheque) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce chèque ?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($cheques->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $cheques->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
