@extends('layouts.app')
@section('content')
<div class="full-screen-table-wrapper">
    <div class="card legacy-panel">
        <header class="legacy-heading"><h1>Mouvements de Stock</h1></header>
        <div class="card-body bg-white">
            <a href="{{ route('mouvement_stocks.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter un Mouvement</a>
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
            @if($parts->total())
                <h2 class="h6">Sorties liées aux interventions</h2>
                @foreach($parts as $part)
                    <p><a href="{{ route('work-orders.show',$part->work_order_id) }}">{{ $part->workOrder?->title }}</a> · {{ $part->quantite }} × {{ $part->designation }}</p>
                @endforeach
                {{ $parts->links() }}
                <h2 class="h6">Mouvements manuels</h2>
            @endif
            <div class="table-responsive">
                <table class="table table-hover align-middle full-screen-table w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Type Opération</th>
                            <th>Article</th>
                            <th>Entrée</th>
                            <th>Sortie</th>
                            <th>Détails</th><th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($mouvements as $mouvement)
                        <tr>
                            <td>{{ $mouvement->date ? $mouvement->date->format('Y-m-d') : '' }}</td>
                            <td>{{ $mouvement->type_operation }}</td>
                            <td>{{ $mouvement->article->designation ?? '' }}</td>
                            <td>{{ $mouvement->entree }}</td>
                            <td>{{ $mouvement->sortie }}</td>
                            <td><details class="auxiliary"><summary>Afficher</summary>
                            <div><b>Rubrique</b> · {{ $mouvement->rubrique }}</div>
                            <div><b>Responsable</b> · {{ $mouvement->responsable }}</div>
                            <div><b>Fournisseur</b> · {{ $mouvement->fournisseur->nom ?? '' }}</div>
                            <div><b>Client</b> · {{ $mouvement->client->nom ?? '' }}</div>
                            <div><b>Ville</b> · {{ $mouvement->ville }}</div>
                            <div><b>Numéro Rapport</b> · {{ $mouvement->numero_rapport }}</div>
                            <div><b>Prix Achat</b> · {{ number_format($mouvement->prix_achat, 2) }}</div>
                            <div><b>Prix Vente</b> · {{ number_format($mouvement->prix_vente, 2) }}</div>
                        </details></td>
                        <td class="text-end">
                                <a href="{{ route('mouvement_stocks.edit', $mouvement) }}" class="btn btn-warning btn-sm">Modifier</a>
                                <form action="{{ route('mouvement_stocks.destroy', $mouvement) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce mouvement ?')">Supprimer</button>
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
@endsection
