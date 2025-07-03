@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Détail du Chèque</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Numéro : {{ $cheque->numero }}</h5>
            <p class="card-text"><strong>Montant :</strong> {{ $cheque->montant }}</p>
            <p class="card-text"><strong>Date d'échéance :</strong> {{ $cheque->date_echeance }}</p>
            <p class="card-text"><strong>Client :</strong> {{ $cheque->client->nom ?? '' }}</p>
            <p class="card-text"><strong>Status :</strong> {{ $cheque->status }}</p>
        </div>
    </div>
    <a href="{{ route('cheques.index') }}" class="btn btn-secondary mt-3">Retour à la liste</a>
    <a href="{{ route('cheques.edit', $cheque) }}" class="btn btn-warning mt-3">Modifier</a>
</div>
@endsection
