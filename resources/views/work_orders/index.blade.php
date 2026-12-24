@extends('layouts.app')

@section('title', 'Interventions')

@section('content')
<section class="work-orders-page">
    <header class="app-page-header">
        <div>
            <div class="app-eyebrow">Opérations terrain</div>
            <h1 class="app-page-title">{{ auth()->user()->role === 'manager' ? 'Interventions' : 'Mes interventions' }}</h1>
            <p class="app-page-description">{{ auth()->user()->role === 'manager' ? 'Planifiez les visites et suivez les interventions de votre équipe.' : 'Ouvrez une visite pour commencer le travail ou rédiger un rapport.' }}</p>
        </div>
        @can('create', \App\Models\WorkOrder::class)
            <a href="{{ route('work-orders.create') }}" class="btn btn-primary"><span aria-hidden="true">+</span> Nouvelle intervention</a>
        @endcan
    </header>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <nav class="d-flex flex-wrap gap-2 mb-3" aria-label="Filtres rapides">
        <a class="btn btn-sm {{ request()->query->count() === 0 ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('work-orders.index') }}">Toutes</a>
        <a class="btn btn-sm {{ request('date') === 'today' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('work-orders.index', ['date' => 'today']) }}">Aujourd’hui</a>
        <a class="btn btn-sm {{ request('date') === 'overdue' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('work-orders.index', ['date' => 'overdue']) }}">En retard</a>
        <a class="btn btn-sm {{ request('status') === 'in_progress' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('work-orders.index', ['status' => 'in_progress']) }}">En cours</a>
        <a class="btn btn-sm {{ request('report') === 'missing' ? 'btn-primary' : 'btn-outline-secondary' }}" href="{{ route('work-orders.index', ['report' => 'missing']) }}">Rapports manquants</a>
    </nav>

    <details class="filters mb-3" @if(request()->filled('search')) open @endif>
        <summary>Rechercher et filtrer <span class="small ms-2 text-muted">{{ $workOrders->total() }} résultat{{ $workOrders->total() === 1 ? '' : 's' }}</span></summary>
        <form method="GET" action="{{ route('work-orders.index') }}" class="pt-3">
        @foreach(['assignment', 'active', 'report'] as $preservedFilter)
            @if(request()->filled($preservedFilter))
                <input type="hidden" name="{{ $preservedFilter }}" value="{{ request($preservedFilter) }}">
            @endif
        @endforeach
        <div class="row g-3 align-items-end">
            <div class="col-md-6 col-xl-3">
                <label for="work-order-search" class="form-label">Recherche</label>
                <input id="work-order-search" type="search" name="search" value="{{ request('search') }}" class="form-control" placeholder="Référence, client, site ou numéro de série">
            </div>
            <div class="col-md-3 col-xl-2">
                <label for="work-order-status" class="form-label">Statut</label>
                <select id="work-order-status" name="status" class="form-select">
                    <option value="">Tous</option>
                    @foreach(\App\Models\WorkOrder::STATUSES as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ __('jobs.'.$status, [], 'fr') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="work-order-priority" class="form-label">Priorité</label>
                <select id="work-order-priority" name="priority" class="form-select">
                    <option value="">Toutes</option>
                    @foreach(['low', 'normal', 'high', 'emergency'] as $priority)
                        <option value="{{ $priority }}" @selected(request('priority') === $priority)>{{ __('jobs.'.$priority, [], 'fr') }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-2">
                <label for="work-order-date" class="form-label">Échéance</label>
                <select id="work-order-date" name="date" class="form-select">
                    <option value="">Toutes</option>
                    <option value="today" @selected(request('date') === 'today')>Aujourd'hui</option>
                    <option value="overdue" @selected(request('date') === 'overdue')>En retard</option>
                </select>
            </div>
            <div class="col-md-5 col-xl-3 d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-primary flex-grow-1">Appliquer</button>
                <a href="{{ route('work-orders.index') }}" class="btn btn-outline-secondary">Réinitialiser</a>
            </div>
        </div>
        </form>
    </details>

    <div class="card job-list">
        @forelse($workOrders as $workOrder)
            <x-job-row :job="$workOrder" :zone="$organizationTimezone"/>
        @empty
            <div class="p-4 text-center">Aucune intervention ne correspond à ces filtres.
                <a href="{{ route('work-orders.index') }}">Voir toutes les interventions</a>
            </div>
        @endforelse
        @if($workOrders->hasPages())
            <div class="card-body border-top">{{ $workOrders->links() }}</div>
        @endif
    </div>
</section>
@endsection
