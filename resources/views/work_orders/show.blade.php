@extends('layouts.app')

@section('title', $workOrder->title)

@section('content')
<section class="work-order-detail">
    <header class="app-page-header">
        <div>
            <a href="{{ route('work-orders.index') }}" class="small text-decoration-none">← Toutes les interventions</a>
            <div class="app-eyebrow mt-3">{{ __('jobs.'.$workOrder->category, [], 'fr') }}</div>
            <h1 class="app-page-title">{{ $workOrder->title }}</h1>
            <p class="app-page-description">{{ $workOrder->site->client->nom }} · {{ $workOrder->site->name }}</p>
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-start">
            <span class="badge rounded-pill fs-6 {{ $workOrder->status === 'completed' ? 'text-bg-success' : ($workOrder->status === 'canceled' ? 'text-bg-secondary' : ($workOrder->status === 'in_progress' ? 'text-bg-primary' : 'text-bg-light')) }}">{{ __('jobs.'.$workOrder->status, [], 'fr') }}</span>
            @if($workOrder->priority === 'emergency')
                <span class="badge rounded-pill text-bg-danger fs-6">Urgence</span>
            @endif
        </div>
    </header>

    @if($allowedNextStatuses && auth()->user()->role === 'technicien')
        <a class="btn btn-primary d-lg-none mb-3" href="#update-job">Mettre à jour le statut ↓</a>
    @endif
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card mb-4 job-summary">
                <div class="card-header bg-white py-3">
                    <h2 class="service-section-title">Résumé de l’intervention</h2>
                    <p class="service-section-subtitle">Contexte client et équipement</p>
                </div>
                <div class="card-body p-4">
                    <dl class="row mb-0">
                        <dt class="col-sm-4 text-muted fw-medium">Type de demande</dt><dd class="col-sm-8">{{ __('jobs.'.$workOrder->category, [], 'fr') }}</dd>
                        <dt class="col-sm-4 text-muted fw-medium">Priorité</dt><dd class="col-sm-8">{{ __('jobs.'.$workOrder->priority, [], 'fr') }}</dd>
                        <dt class="col-sm-4 text-muted fw-medium">Équipement</dt>
                        <dd class="col-sm-8">{{ $workOrder->asset?->asset_type ?? 'Non précisé' }} {{ $workOrder->asset?->manufacturer }} {{ $workOrder->asset?->model }}</dd>
                        <dt class="col-sm-4 text-muted fw-medium">Technicien</dt><dd class="col-sm-8">{{ $workOrder->assignedEmployee?->nom ?? 'Non affectée' }}</dd>
                        <dt class="col-sm-4 text-muted fw-medium">Planifiée</dt><dd class="col-sm-8">{{ $workOrder->scheduled_at?->setTimezone($organizationTimezone)->format('d/m/Y à H:i') ?? 'Non planifiée' }}</dd>
                        <dt class="col-sm-4 text-muted fw-medium">Symptômes</dt><dd class="col-sm-8 text-break">{{ $workOrder->description ?? 'Aucun détail fourni.' }}</dd>
                    </dl>
                    <details class="auxiliary">
                        <summary>Références techniques</summary>
                        <p>Intervention · {{ $workOrder->reference }}</p>
                        @if($workOrder->asset?->serial_number)
                            <p>Numéro de série · {{ $workOrder->asset->serial_number }}</p>
                        @endif
                    </details>
                </div>
            </div>

            @can('schedule', $workOrder)
                @if(in_array($workOrder->status, ['new', 'scheduled'], true))
                    <div class="card mb-4">
                        <div class="card-header bg-white py-3">
                            <h2 class="service-section-title">Affecter et planifier</h2>
                            <p class="service-section-subtitle">Choisissez le technicien et l’heure de visite.</p>
                        </div>
                        <div class="card-body p-4">
                            @if($employees->isEmpty())
                                <p class="text-muted mb-0">Créez d'abord un technicien dans <a href="{{ route('employes.index') }}">Employés</a>.</p>
                            @else
                                <form method="POST" action="{{ route('work-orders.schedule', $workOrder) }}">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-6 mb-3">
                                            <label for="assigned-employee" class="form-label">Technicien</label>
                                            <select id="assigned-employee" name="assigned_employee_id" class="form-select" required>
                                                <option value="">Choisir</option>
                                                @foreach($employees as $employee)
                                                    <option value="{{ $employee->id }}" @selected(old('assigned_employee_id', $workOrder->assigned_employee_id) == $employee->id)>{{ $employee->nom }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-6 mb-3">
                                            <label for="scheduled-at" class="form-label">Date et heure</label>
                                            <input id="scheduled-at" type="datetime-local" name="scheduled_at" class="form-control" value="{{ old('scheduled_at', $workOrder->scheduled_at?->setTimezone($organizationTimezone)->format('Y-m-d\TH:i')) }}" required>
                                        </div>
                                    </div>
                                    <button class="btn btn-primary" type="submit">Enregistrer la planification</button>
                                </form>
                            @endif
                        </div>
                    </div>
                @endif
            @endcan

            @if($allowedNextStatuses)
                <div class="card" id="update-job">
                    <div class="card-header bg-white py-3">
                        <h2 class="service-section-title">Mettre à jour l’intervention</h2>
                        <p class="service-section-subtitle">Chaque changement est ajouté à l’historique.</p>
                    </div>
                    <div class="card-body p-4">
                        <form method="POST" action="{{ route('work-orders.status', $workOrder) }}">
                            @csrf
                            @method('PATCH')
                            <div class="mb-3">
                                <label for="next-status" class="form-label">Nouveau statut</label>
                                <select id="next-status" name="status" class="form-select" required>
                                    @foreach($allowedNextStatuses as $status)
                                        <option value="{{ $status }}">{{ __('jobs.'.$status, [], 'fr') }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="mb-3">
                                <label for="status-notes" class="form-label">Note (facultatif)</label>
                                <textarea id="status-notes" name="notes" class="form-control" rows="2"></textarea>
                            </div>
                            <button class="btn btn-primary" type="submit">Enregistrer le statut</button>
                        </form>
                    </div>
                </div>
            @endif

            @if($workOrder->status !== 'canceled')
                <a class="btn btn-outline-primary mt-3" href="{{ route('rapport.create', ['work_order_id' => $workOrder->id]) }}">
                    + Créer le rapport d’intervention
                </a>
            @endif

            <div class="card mt-4">
                <div class="card-header bg-white py-3">
                    <h2 class="service-section-title">Rapports d’intervention</h2>
                </div>
                <div class="card-body p-4">
                    @forelse($workOrder->rapports as $rapport)
                        <p class="mb-1">
                            <a href="{{ route('rapport.show', $rapport) }}">
                                {{ $rapport->start_date?->format('d/m/Y H:i') ?? 'Rapport' }} — {{ $rapport->reason }}
                            </a>
                        </p>
                    @empty
                        <p class="text-muted mb-0">Aucun rapport lié à cette intervention.</p>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            @include('work_orders.billing')
            <div class="card">
                <div class="card-header bg-white py-3">
                    <h2 class="service-section-title">Historique de l’intervention</h2>
                    <p class="service-section-subtitle">Suivi des changements et de leur auteur</p>
                </div>
                <div class="card-body px-4 py-2">
                    <ol class="list-group list-group-numbered list-group-flush">
                        @forelse($workOrder->events as $event)
                            <li class="list-group-item px-0 py-3">
                                <div class="fw-semibold">
                                    {{ $event->from_status ? __('jobs.'.$event->from_status, [], 'fr').' → ' : '' }}{{ __('jobs.'.$event->to_status, [], 'fr') }}
                                </div>
                                <div class="small text-muted">{{ $event->created_at->setTimezone($organizationTimezone)->format('d/m/Y H:i') }} · {{ $event->actor?->username ?? 'Système' }}</div>
                                @if($event->notes)<div class="small mt-1">{{ $event->notes }}</div>@endif
                            </li>
                        @empty
                            <li class="list-group-item px-0 text-muted">Aucun événement enregistré.</li>
                        @endforelse
                    </ol>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
