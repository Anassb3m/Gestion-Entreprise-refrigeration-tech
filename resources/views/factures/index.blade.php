@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1 class="mb-4 fw-bold text-primary"><i class="bi bi-receipt me-2"></i>Factures par Trimestre</h1>
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @php
        $grouped = $factures->groupBy(function($facture) {
            return $facture->trimestre ? $facture->trimestre->nom : 'Sans trimestre';
        });
    @endphp
    <div class="row g-4">
        @foreach($grouped as $trimestre => $facturesTrimestre)
            <div class="col-12">
                <div class="card mb-0 shadow border-0 animate__animated animate__fadeIn">
                    <div class="card-header bg-gradient bg-primary text-white d-flex justify-content-between align-items-center rounded-top">
                        <span class="fw-semibold"><i class="bi bi-calendar3 me-2"></i>{{ $trimestre }}</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0" style="min-width: 700px;">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 120px;">#</th>
                                        <th style="width: 120px;">Date</th>
                                        <th>Client</th>
                                        <th style="width: 140px;">Total</th>
                                        <th style="width: 200px;" class="text-center">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                @forelse($facturesTrimestre as $facture)
                                    <tr>
                                        <td class="fw-bold text-primary">{{ $facture->numero }}</td>
                                        <td>{{ $facture->date ? $facture->date->format('d/m/Y') : '-' }}</td>
                                        <td>{{ $facture->nom_client }}</td>
                                        <td class="fw-semibold">{{ number_format($facture->total, 2, ',', ' ') }} DH</td>
                                        <td class="text-center">
                                            <a href="{{ route('factures.show', $facture) }}" class="btn btn-sm btn-outline-primary me-1" title="Afficher"><i class="bi bi-eye-fill"></i></a>
                                            <a href="{{ route('factures.edit', $facture) }}" class="btn btn-sm btn-outline-warning me-1" title="Modifier"><i class="bi bi-pencil-square"></i></a>
                                            <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="d-inline" onsubmit="return confirm('Supprimer cette facture ?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-outline-danger me-1" title="Supprimer"><i class="bi bi-trash-fill"></i></button>
                                            </form>
                                            <a href="{{ route('factures.download', $facture) }}" class="btn btn-sm btn-outline-success" title="Télécharger PDF"><i class="bi bi-download"></i></a>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center text-muted">Aucune facture trouvée pour ce trimestre.</td>
                                    </tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
