@extends('layouts.app')

@section('content')
<div class="container document-page">
    <h1>Détail du Bon de Commande</h1>
    <div class="card mb-4">
        <div class="card-body">
            <div><strong>Numéro :</strong> {{ $bonCommande->numero }}</div>
            <div><strong>Date :</strong> {{ $bonCommande->date->format('d/m/Y') }}</div>
            <div><strong>Client :</strong> {{ $bonCommande->nom_client }}</div>
            <div><strong>Adresse :</strong> {{ $bonCommande->adresse_client }}</div>
            <div><strong>ICE :</strong> {{ $bonCommande->ice_client }}</div>
            <div><strong>Total :</strong> {{ $bonCommande->total }}</div>
            <div><strong>Trimestre :</strong> {{ $bonCommande->trimestre->nom ?? '' }}</div>
        </div>
    </div>
    <x-document-summary :doc="$bonCommande"/>
    <h4>Produits</h4>
    <div class="table-responsive">
        <table class="table table-bordered">
            <thead>
                <tr>

                    <th>Désignation</th>
                    <th>Unité</th>
                    <th>Quantité</th>
                    <th>Prix Unitaire</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bonCommande->products as $product)
                <tr>

                    <td>{{ $product->designation }}
                        @if($product->reference)
                            <details class="auxiliary"><summary>Référence</summary>{{ $product->reference }}</details>
                        @endif</td>
                    <td>{{ $product->unite }}</td>
                    <td>{{ $product->quantite }}</td>
                    <td>{{ $product->prix_unitaire }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    <a href="{{ route('bon_commandes.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('bon_commandes.download', $bonCommande) }}" class="btn btn-success">Télécharger PDF</a>
</div>
@endsection
