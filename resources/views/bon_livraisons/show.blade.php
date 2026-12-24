@extends('layouts.app')

@section('content')
<div class="container document-page">
    <h1>Détail du Bon de Livraison</h1>
    <div class="card mb-4">
        <div class="card-body">
            <div><strong>Numéro :</strong> {{ $bonLivraison->numero }}</div>
            <div><strong>Date :</strong> {{ $bonLivraison->date->format('d/m/Y') }}</div>
            <div><strong>Client :</strong> {{ $bonLivraison->nom_client }}</div>
            <div><strong>Adresse :</strong> {{ $bonLivraison->adresse_client }}</div>
            <div><strong>ICE :</strong> {{ $bonLivraison->ice_client }}</div>
            <div><strong>Total :</strong> {{ $bonLivraison->total }}</div>
            <div><strong>Trimestre :</strong> {{ $bonLivraison->trimestre->nom ?? '' }}</div>
        </div>
    </div>
    <x-document-summary :doc="$bonLivraison"/>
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
                @foreach($bonLivraison->products as $product)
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
    <a href="{{ route('bon_livraisons.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('bon_livraisons.download', $bonLivraison) }}" class="btn btn-success">Télécharger PDF</a>
</div>
@endsection
