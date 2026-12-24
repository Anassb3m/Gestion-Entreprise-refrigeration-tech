@props(['documents','resource','heading','action'])
@php($billed = fn($rows) => $resource === 'factures' ? $rows->whereIn('stage',['issued','credited','credit'])->sum('total') : $rows->sum('total'))
<header class="app-page-header">
    <div>
        <div class="app-eyebrow">Gestion commerciale</div>
        <h1 class="app-page-title">{{ $heading }}</h1>
        <p class="app-page-description">{{ $documents->count() }} documents · {{ number_format($billed($documents), 2, ',', ' ') }} DH au total</p>
    </div>
    <a href="{{ route($resource.'.create') }}" class="btn btn-primary">+ {{ $action }}</a>
</header>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@forelse($documents->groupBy('trimestre_id') as $group)
    <section class="card mb-3">
        <header class="panel-heading">
            <h2>{{ $group->first()->trimestre?->nom ?? 'Sans trimestre' }}</h2>
            <b>{{ number_format($billed($group), 2, ',', ' ') }} DH</b>
        </header>
        @foreach($group as $document)
            <article class="record">
                <div><strong>{{ $document->nom_client }}</strong><small>{{ $document->numero }}</small>
                    @if($resource==='factures')<span class="signal">{{ $document->label() }}</span>@endif</div>
                <div>{{ $document->date?->format('d/m/Y') }}</div>
                <b>{{ number_format($document->total, 2, ',', ' ') }} DH</b>
                <div class="record-actions">
                    <a class="btn btn-outline-primary" href="{{ route($resource.'.show', $document) }}">Ouvrir</a>
                    <a class="btn btn-outline-secondary" href="{{ route($resource.'.download', $document) }}">PDF</a>
                    @unless($resource==='factures' && $document->stage!=='draft')
                    <a class="btn btn-outline-secondary" href="{{ route($resource.'.edit', $document) }}">Modifier</a>
                    <form action="{{ route($resource.'.destroy', $document) }}" method="POST" onsubmit="return confirm('Supprimer ce document ?')">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-outline-danger">Supprimer</button>
                    </form>
                    @endunless
                </div>
            </article>
        @endforeach
    </section>
@empty
    <div class="card p-4">Aucun document enregistré. Utilisez « {{ $action }} » pour commencer.</div>
@endforelse
