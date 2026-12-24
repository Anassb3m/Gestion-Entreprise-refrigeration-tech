@props(['job','zone','compact'=>false])
@php
    $time = $job->scheduled_at?->setTimezone($zone);
    $late = $job->status === 'scheduled' && $time?->isPast();
    $urgent = $job->priority === 'emergency' && !in_array($job->status,['completed','canceled']);
@endphp
<a class="job-row {{ $compact ? 'compact' : '' }}" href="{{ route('work-orders.show', $job) }}">
    <div class="job-info">
        <strong>{{ $job->title }}</strong>
        <small>{{ $job->site->client->nom }} · {{ $job->site->name }}</small>
        @unless($compact)
            <small data-reference="{{ $job->reference }}">{{ $job->asset?->asset_type ?? 'Sans équipement' }}</small>
        @endunless
    </div>
    <div class="job-when">
        <b>{{ $time?->format('d/m · H:i') ?? 'À planifier' }}</b>
        <small>{{ $job->assignedEmployee?->nom ?? 'À affecter' }}</small>
    </div>
    <div class="job-state">
        @if($urgent || $late)
            <span class="signal danger">{{ $urgent ? 'Urgence' : 'En retard' }}</span>
        @endif
        @if(!$compact || (!$urgent && !$late))
            <span class="signal">{{ __('jobs.'.$job->status, [], 'fr') }}</span>
        @endif
        @if(!$compact && !$urgent)
            <small>{{ __('jobs.'.$job->priority, [], 'fr') }}</small>
        @endif
    </div>
    <span class="job-open"><span class="visually-hidden">Ouvrir</span><x-symbol name="next"/></span>
</a>
