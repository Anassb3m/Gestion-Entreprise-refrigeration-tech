@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail du Devis</h1>
    <div class="card mb-4">
        <div class="card-body">
            <div><strong>Numéro :</strong> {{ $devis->numero }}</div>
            <div><strong>Date :</strong> {{ $devis->date->format('d/m/Y') }}</div>
            <div><strong>Client :</strong> {{ $devis->nom_client }}</div>
            <div><strong>Adresse :</strong> {{ $devis->adresse_client }}</div>
            <div><strong>ICE :</strong> {{ $devis->ice_client }}</div>
            <div><strong>Total :</strong> {{ $devis->total }}</div>
            <div><strong>Trimestre :</strong> {{ $devis->trimestre->nom ?? '' }}</div>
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
                @foreach($devis->products as $product)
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
    <a href="{{ route('devis.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('devis.download', $devis) }}" class="btn btn-success">Télécharger PDF</a>
</div>
@endsection
