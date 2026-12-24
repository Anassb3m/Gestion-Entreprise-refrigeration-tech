@extends('layouts.app')
@section('title', 'Rapports')
@section('content')
<header class="app-page-header">
    <div>
        <div class="app-eyebrow">Interventions</div>
        <h1 class="app-page-title">Rapports</h1>
    </div>
    <a href="{{ route('rapport.create') }}" class="btn btn-primary"><x-symbol name="plus"/> Nouveau rapport</a>
</header>
<div class="card">
    @forelse($rapports as $rapport)
        <article class="record">
            <div>
                <strong>{{ $rapport->client?->nom }}</strong>
                @if($rapport->workOrder)
                    <small><a href="{{ route('work-orders.show', $rapport->workOrder) }}">{{ $rapport->workOrder->title }}</a></small>
                @else
                    <small>{{ $rapport->reason }}</small>
                @endif
            </div>
            <div>{{ $rapport->start_date?->format('d/m/Y') }}<small>{{ $rapport->start_date?->format('H:i') }} · {{ substr($rapport->end_time ?? '',0,5) }}</small></div>
            <div>{{ $rapport->technicians->pluck('nom')->join(', ') }}</div>
            <div class="record-actions">
                <a href="{{ route('rapport.show', $rapport) }}" class="btn btn-outline-primary">Ouvrir</a>
                <a href="{{ route('rapport.pdf', $rapport) }}" class="btn btn-outline-secondary">PDF</a>
            </div>
        </article>
    @empty
        <p class="text-muted p-4 mb-0">Aucun rapport trouvé.</p>
    @endforelse
</div>
@endsection
