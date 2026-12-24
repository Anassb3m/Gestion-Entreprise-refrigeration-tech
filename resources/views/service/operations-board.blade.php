<div class="operations-board">
    <section class="ops-panel">
        <header>
            <h2>À traiter en priorité</h2>
            <span class="ops-count">{{ $serviceOverview['priority_work_orders']->count() }}{{ $serviceOverview['priority_work_orders']->count() === 8 ? '+' : '' }}</span>
        </header>
        @forelse($serviceOverview['priority_work_orders'] as $job)
            @php
                $urgent = $job->priority === 'emergency';
                $visit = $job->scheduled_at?->setTimezone($zone);
            @endphp
            <a class="ops-task {{ $urgent ? 'emergency' : 'late' }}" href="{{ route('work-orders.show', $job) }}">
                <span class="ops-icon"><x-symbol :name="$urgent ? 'alert' : 'clock'"/></span>
                <div class="ops-info">
                    <strong>{{ $job->title }}</strong>
                    <small>{{ $job->site->client->nom }} · {{ $job->site->name }}</small>
                    <small>{{ $job->assignedEmployee?->nom ?? 'Technicien à affecter' }}</small>
                </div>
                <div class="ops-deadline">
                    <b>{{ $urgent ? 'Urgence' : 'En retard' }}</b>
                    <small>{{ $visit?->format('d/m · H:i') ?? 'À planifier' }}</small>
                </div>
                <x-symbol name="next"/>
            </a>
        @empty
            <p class="ops-empty">Aucune urgence ni visite en retard.</p>
        @endforelse
    </section>

    <section class="ops-panel agenda">
        <header>
            <h2>Planning du jour</h2>
            <a href="{{ route('work-orders.index', ['date'=>'today']) }}">Voir tout <x-symbol name="next"/></a>
        </header>
        @forelse($serviceOverview['today_work_orders'] as $job)
            @php
                $visit = $job->scheduled_at?->setTimezone($zone);
                $active = $job->status === 'in_progress';
            @endphp
            <a class="ops-visit {{ $active ? 'active-visit' : '' }}" href="{{ route('work-orders.show', $job) }}">
                <div class="ops-time">
                    {{ $visit?->format('H:i') ?? '—' }}
                    @if($visit && !$visit->isToday())
                        <small>{{ $visit->format('d/m') }}</small>
                    @endif
                </div>
                <div class="ops-info">
                    <strong>{{ $job->title }}</strong>
                    <small>{{ $job->site->client->nom }} · {{ $job->site->name }}</small>
                    <div class="ops-person">
                        <span>{{ mb_strtoupper(mb_substr($job->assignedEmployee?->nom ?? '–', 0, 1)) }}</span>
                        {{ $job->assignedEmployee?->nom ?? 'À affecter' }}
                        <b>{{ $active ? 'En cours' : 'Planifiée' }}</b>
                    </div>
                </div>
                <x-symbol name="next"/>
            </a>
        @empty
            <p class="ops-empty">Aucune visite en cours ou à venir aujourd’hui.</p>
        @endforelse
        @if($serviceOverview['missing_reports']->isNotEmpty())
            <div class="ops-reports">
                <header>
                    <h3>Rapports manquants</h3>
                    <a href="{{ route('work-orders.index', ['report'=>'missing']) }}">Voir tout ({{ $serviceOverview['counts']['completed_without_report'] }})</a>
                </header>
                @foreach($serviceOverview['missing_reports'] as $job)
                    <a class="ops-report" href="{{ route('work-orders.show', $job) }}">
                        <span class="ops-icon"><x-symbol name="quote"/></span>
                        <div class="ops-info">
                            <strong>{{ $job->title }}</strong>
                            <small>{{ $job->site->client->nom }} · {{ $job->assignedEmployee?->nom ?? 'Non affectée' }}</small>
                        </div>
                        <x-symbol name="next"/>
                    </a>
                @endforeach
            </div>
        @endif
    </section>
</div>
