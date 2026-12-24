@extends('layouts.app')

@section('content')
<div class="container document-page">
    <h1>{{ $facture->stage === 'credit' ? 'Avoir' : 'Facture' }} · {{ $facture->label() }}</h1>
    @if($facture->stage==='draft')
        <form class="mb-3" action="{{ route('factures.transition',$facture) }}" method="POST">
            @csrf
            <button name="action" value="confirm" class="btn btn-primary">Valider et verrouiller</button>
            <a class="btn btn-secondary" href="{{ route('factures.edit',$facture) }}">Modifier</a>
        </form>
    @endif
    @if($facture->original_id)
        <a href="{{ route('factures.show',$facture->original_id) }}">Voir la facture d’origine</a>
    @endif
    @if($facture->stage==='credited')
        <a href="{{ route('factures.show',\App\Models\Facture::where('original_id',$facture->id)->firstOrFail()) }}">Voir l’avoir</a>
    @endif
    @if($facture->correction_reason)<p>Motif · {{ $facture->correction_reason }}</p>@endif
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
    @include('factures.payments')
    <x-document-summary :doc="$facture"/>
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
                @foreach($facture->products as $product)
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
    <a href="{{ route('factures.index') }}" class="btn btn-secondary">Retour</a>
    <a href="{{ route('factures.download', $facture) }}" class="btn btn-success">Télécharger PDF</a>
    @if($facture->stage==='draft' || ($facture->stage==='issued' && !$facture->payments()->exists()))
        <details class="auxiliary mt-4">
            <summary>{{ $facture->stage==='draft' ? 'Annuler le brouillon' : 'Créer un avoir intégral' }}</summary>
            <form method="POST" action="{{ route('factures.transition',$facture) }}">
                @csrf
                <label class="form-label">Motif de la correction<input class="form-control" name="reason" maxlength="255" required></label>
                <button class="btn btn-outline-danger" name="action" value="{{ $facture->stage==='draft'?'cancel':'credit' }}">Confirmer</button>
            </form>
        </details>
    @endif
</div>
@endsection
