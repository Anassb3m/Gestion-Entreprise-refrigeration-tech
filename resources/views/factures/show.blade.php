@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail de la Facture</h1>
    <div class="card mb-4">
        <div class="card-body">
            <div><strong>Numéro :</strong> {{ $facture->numero }}</div>
            <div><strong>Date :</strong> {{ $facture->date->format('d/m/Y') }}</div>
            <div><strong>Client :</strong> {{ $facture->nom_client }}</div>
            <div><strong>Adresse :</strong> {{ $facture->adresse_client }}</div>
            <div><strong>ICE :</strong> {{ $facture->ice_client }}</div>
            <div><strong>Total :</strong> {{ $facture->total }}</div>
            <div><strong>Trimestre :</strong> {{ $facture->trimestre->nom ?? '' }}</div>
        </div>
    </div>
    <h4>Produits</h4>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Référence</th>
                    <th>Désignation</th>
                    <th>Unité</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($facture->products as $product)
                <tr>
                    <td>{{ $product->reference }}</td>
                    <td>{{ $product->designation }}</td>
                    <td>{{ $product->unite }}</td>
                    <td>{{ $product->quantite }}</td>
                    <td>{{ $product->prix_unitaire }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a href="{{ route('factures.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('factures.download', $facture) }}" class="btn btn-success">Télécharger PDF</a>
</div>
@endsection
