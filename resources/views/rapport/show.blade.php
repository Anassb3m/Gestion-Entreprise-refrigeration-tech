@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Détail du Rapport</h1>
    <div class="card mb-4">
        <div class="card-body">
            <h5 class="card-title">Client : {{ $rapport->client->nom ?? '' }}</h5>
            <p><strong>Date début :</strong> {{ $rapport->start_date ? $rapport->start_date->format('Y-m-d H:i') : '' }}</p>
            <p><strong>Heure fin :</strong> {{ $rapport->end_time }}</p>
            <p><strong>Techniciens :</strong>
                @foreach($rapport->technicians as $tech)
                    <span class="badge bg-info">{{ $tech->nom }}</span>
                @endforeach
            </p>
            <p><strong>Motif :</strong> {{ $rapport->reason }}</p>
            <p><strong>Composants :</strong>
                @if($rapport->components)
                    {{ implode(', ', $rapport->components) }}
                @endif
            </p>
            <p><strong>Rapport de travail :</strong> {{ $rapport->work_report }}</p>
            <p><strong>Fournitures :</strong> {{ $rapport->materials }}</p>
            <p><strong>Recommandations :</strong> {{ $rapport->recommendations }}</p>
            <p><strong>Créé par :</strong> {{ $rapport->creator->nom ?? '' }}</p>
            @if($rapport->photo)
                <div class="mb-3">
                    <img src="{{ asset('storage/' . $rapport->photo) }}" alt="Photo" class="img-fluid rounded" style="max-width:400px;">
                </div>
            @endif
            <a href="{{ route('rapport.pdf', $rapport) }}" class="btn btn-secondary">Télécharger PDF</a>
        </div>
    </div>
    <a href="{{ route('rapport.index') }}" class="btn btn-outline-primary">Retour à la liste</a>
</div>
@endsection
