@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Factures</h1></header>
                <div class="card-body bg-white">
                    <a href="{{ route('factures.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter une Facture</a>
                    <div class="table-responsive">
                        @php
                            $grouped = $factures->groupBy(function($facture) {
                                return $facture->trimestre ? $facture->trimestre->nom : 'Sans Trimestre';
                            });
                        @endphp
                        @foreach($grouped as $trimestre => $facturesTrimestre)
                            <div class="mb-2 mt-4 fw-bold bg-warning p-2">TRIMESTRE {{ $trimestre }}</div>
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Date</th>
                                        <th>Clt</th>
                                        <th>N° de Facture</th>
                                        <th>Montant</th>
                                        <th>Accusé</th>
                                        <th>Règlement</th>
                                        <th>Mode de Paiement</th>
                                        <th>Selon</th>
                                        <th>Donneur de Fac</th>
                                        <th>Date Fac</th>
                                        <th class="text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($facturesTrimestre as $facture)
                                    <tr>
                                        <td>{{ $facture->date ? $facture->date->format('d/m/Y') : '' }}</td>
                                        <td>{{ $facture->client ? $facture->client->nom : '-' }}</td>
                                        <td>{{ $facture->numero_facture }}</td>
                                        <td class="fw-bold text-danger">{{ number_format($facture->montant, 2) }}</td>
                                        <td>{{ $facture->accuse }}</td>
                                        <td>{{ $facture->reglement }}</td>
                                        <td>{{ $facture->mode_paiement }}</td>
                                        <td>{{ $facture->selon }}</td>
                                        <td>{{ $facture->donneur_de_fac }}</td>
                                        <td>{{ $facture->date_fac ? $facture->date_fac->format('d/m/Y') : '' }}</td>
                                        <td class="text-end">
                                            <a href="{{ route('factures.edit', $facture) }}" class="btn btn-warning btn-sm">Modifier</a>
                                            <a href="{{ route('factures.pdf', $facture->id) }}" class="btn btn-secondary btn-sm" title="Télécharger PDF">PDF</a>
                                            <form action="{{ route('factures.destroy', $facture) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette facture ?')">Supprimer</button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
