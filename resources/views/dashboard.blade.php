@extends('layouts.app')

@section('title', 'Vue d’ensemble')

@section('content')
<section class="service-dashboard">
    <header class="app-page-header">
        <div>
            <div class="app-eyebrow">Centre de pilotage</div>
            <h1 class="app-page-title">Vue d’ensemble</h1>
            <p class="app-page-description">{{ now($serviceOverview['timezone'])->locale('fr')->translatedFormat('l j F Y') }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('service-catalog.index') }}" class="btn btn-outline-secondary">Clients & équipements</a>
            <a href="{{ route('work-orders.create') }}" class="btn btn-primary"><span aria-hidden="true">+</span> Nouvelle intervention</a>
        </div>
    </header>

    <div class="metric-grid">
        @foreach([
            ['key' => 'unassigned', 'label' => 'À affecter', 'hint' => 'Interventions sans technicien', 'color' => '#d39b27', 'filters' => ['status' => 'new', 'assignment' => 'unassigned']],
            ['key' => 'scheduled_today', 'label' => "Aujourd'hui", 'hint' => 'Visites et travaux en cours', 'color' => '#2679a8', 'filters' => ['date' => 'today']],
            ['key' => 'overdue', 'label' => 'En retard', 'hint' => 'Visites planifiées dépassées', 'color' => '#c34b55', 'filters' => ['date' => 'overdue']],
            ['key' => 'in_progress', 'label' => 'En cours', 'hint' => 'Interventions actives', 'color' => '#278c83', 'filters' => ['status' => 'in_progress']],
            ['key' => 'completed_without_report', 'label' => 'Rapports manquants', 'hint' => 'Travaux terminés à documenter', 'color' => '#7965a8', 'filters' => ['report' => 'missing']],
            ['key' => 'emergency_open', 'label' => 'Urgences ouvertes', 'hint' => 'Demandes à priorité urgente', 'color' => '#c34b55', 'filters' => ['priority' => 'emergency', 'active' => '1']],
        ] as $metric)
            <div class="metric-cell">
                <a href="{{ route('work-orders.index', $metric['filters']) }}" class="text-decoration-none" aria-label="{{ $metric['label'] }} : {{ $serviceOverview['counts'][$metric['key']] }} interventions">
                    <div class="metric" style="--stat-color: {{ $metric['color'] }}">
                        <div class="metric-inner">
                            <div class="metric-name">{{ $metric['label'] }}</div>
                            <div class="metric-number"><x-symbol :name="['team','calendar','clock','jobs','quote','alert'][$loop->index]"/> {{ $serviceOverview['counts'][$metric['key']] }}</div>
                            <div class="visually-hidden">{{ $metric['hint'] }}</div>
                        </div>
                    </div>
                </a>
            </div>
        @endforeach
    </div>

    @include('service.operations-board', ['zone' => $serviceOverview['timezone']])
</section>
<section class="business-overview">
    <header class="app-page-header align-items-center">
        <h2 class="h5 fw-bold mb-0">Activité de l’entreprise</h2>
        <a href="{{ route('dashboard.report') }}" class="btn btn-outline-secondary btn-sm">Télécharger le rapport</a>
    </header>
    <div class="dispatch">
        <section class="card">
            <header class="panel-heading"><h2>Facturation mensuelle</h2><small>12 derniers mois · DH</small></header>
            <div class="p-3">
                @forelse($monthlyRevenue->reverse() as $month)
                    <div class="bar-line">
                        <span>{{ sprintf('%02d/%d', $month->month, $month->year) }}</span>
                        <progress value="{{ $month->total }}" max="{{ max(1,$monthlyRevenue->max('total')) }}"></progress>
                        <b>{{ number_format($month->total, 2, ',', ' ') }}</b>
                    </div>
                @empty
                    <p>Aucune facture sur cette période.</p>
                @endforelse
            </div>
        </section>
        <section class="card">
            <header class="panel-heading"><h2>Documents et équipe</h2></header>
            <div class="ledger">
                @foreach([['factures','Factures',$facturesCount],['devis','Devis',$devisCount],['bon_commandes','Commandes',$bcCount],['bon_livraisons','Livraisons',$blCount],['employes','Équipe',$employesCount]] as [$route,$label,$count])
                    <a href="{{ route($route.'.index') }}">{{ $label }} <b>{{ $count }}</b></a>
                @endforeach
            </div>
        </section>
    </div>
    <details class="filters mt-3">
        <summary>Trésorerie, clients, produits et carburant</summary>
        <div class="row g-4 pt-2">
            <div class="col-md-6">
                <h3 class="h6">Trésorerie · DH</h3>
                @foreach(['Encaissements'=>$encaissementTotal,'Décaissements'=>$decaissementTotal,'Chèques débités'=>$totalDebit,'Chèques crédités'=>$totalCredit] as $label=>$value)
                    <p>{{ $label }} · {{ number_format($value,2,',',' ') }}</p>
                @endforeach
                <p>Chèques · {{ $totalCheques }}</p>
                @if($nextCheque)
                    <p>Prochain chèque · {{ $nextCheque->numero }} · {{ $nextCheque->client?->nom }} · {{ $nextCheque->date?->format('d/m/Y') }} · {{ number_format($nextCheque->montant_debit,2,',',' ') }} DH</p>
                @endif
            </div>
            <div class="col-md-6">
                <h3 class="h6">Principaux clients</h3>
                @forelse($topClients as $client)
                    <p>{{ $client->nom_client }} · {{ number_format($client->total,2,',',' ') }} DH</p>
                @empty
                    <p>Aucune facture.</p>
                @endforelse
                <h3 class="h6">Produits les plus vendus</h3>
                @foreach($topProducts as $product)
                    <p>{{ $product->designation }} · {{ $product->qty }}</p>
                @endforeach
                <h3 class="h6">Carburant</h3>
                @forelse($gazoilMonthly as $month)
                    <p>{{ $month->month }}/{{ $month->year }} · {{ number_format($month->total,2,',',' ') }} DH</p>
                @empty
                    <p>Aucune dépense enregistrée.</p>
                @endforelse
            </div>
        </div>
    </details>
</section>
@endsection
