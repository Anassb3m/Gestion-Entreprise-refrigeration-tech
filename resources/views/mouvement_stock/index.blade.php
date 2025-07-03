@extends('layouts.app')

@section('content')
<style>
    body, html {
        height: 100%;
        margin: 0;
        padding: 0;
    }
    .full-screen-table-wrapper {
        position: fixed;
        top: 56px; /* adjust if you have a navbar */
        left: 0;
        right: 0;
        bottom: 0;
        background: #f8fafc;
        z-index: 1;
        overflow: auto;
        padding: 24px 12px 12px 12px;
    }
    .full-screen-table {
        min-width: 1800px;
    }
</style>
<div class="full-screen-table-wrapper">
    <div class="card shadow border-0 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
            <i class="bi bi-arrow-left-right"></i> Liste des Mouvements de Stock
        </div>
        <div class="card-body bg-light">
            <a href="{{ route('mouvement_stocks.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Mouvement</a>
            
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Nombre de mouvements</h6>
                            <h3 class="fw-bold">{{ $totalMouvements }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Total Entrée</h6>
                            <h3 class="fw-bold">{{ number_format($totalEntree, 2) }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Total Sortie</h6>
                            <h3 class="fw-bold">{{ number_format($totalSortie, 2) }}</h3>
                        </div>
                    </div>
                </div>
            </div>

            <div class="table-responsive" style="min-height:400px;">
                <table class="table table-hover align-middle full-screen-table w-100">
                    <thead class="table-light">
                        <tr>
                            <th>#</th>
                            <th>Date</th>
                            <th>Type Opération</th>
                            <th>Article</th>
                            <th>Rubrique</th>
                            <th>Responsable</th>
                            <th>Entrée</th>
                            <th>Sortie</th>
                            <th>Fournisseur</th>
                            <th>Client</th>
                            <th>Ville</th>
                            <th>Numéro Rapport</th>
                            <th>Prix Achat</th>
                            <th>Prix Vente</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mouvements as $mouvement)
                        <tr>
                            <td>{{ $mouvement->id }}</td>
                            <td>{{ $mouvement->date ? $mouvement->date->format('Y-m-d') : '' }}</td>
                            <td>{{ $mouvement->type_operation }}</td>
                            <td>{{ $mouvement->article->designation ?? '' }}</td>
                            <td>{{ $mouvement->rubrique }}</td>
                            <td>{{ $mouvement->responsable }}</td>
                            <td>{{ $mouvement->entree }}</td>
                            <td>{{ $mouvement->sortie }}</td>
                            <td>{{ $mouvement->fournisseur->nom ?? '' }}</td>
                            <td>{{ $mouvement->client->nom ?? '' }}</td>
                            <td>{{ $mouvement->ville }}</td>
                            <td>{{ $mouvement->numero_rapport }}</td>
                            <td>{{ number_format($mouvement->prix_achat, 2) }}</td>
                            <td>{{ number_format($mouvement->prix_vente, 2) }}</td>
                            <td class="text-end">
                                <a href="{{ route('mouvement_stocks.edit', $mouvement) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('mouvement_stocks.destroy', $mouvement) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce mouvement ?')"><i class="bi bi-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if($mouvements->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $mouvements->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
