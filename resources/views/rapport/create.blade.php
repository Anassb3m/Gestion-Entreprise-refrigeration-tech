@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <h1>Créer un Rapport d'Intervention</h1>
    <form action="{{ route('rapport.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="work_order_id" class="form-label">Intervention liée</label>
            <select class="form-select" id="work_order_id" name="work_order_id" @required(auth()->user()->role === 'technicien')>
                @if(auth()->user()->role !== 'technicien')
                    <option value="">Aucune (rapport historique)</option>
                @endif
                @foreach($workOrders as $workOrder)
                    <option data-reference="{{ $workOrder->reference }}" value="{{ $workOrder->id }}" @selected(old('work_order_id', $selectedWorkOrder?->id) == $workOrder->id)>
                        {{ $workOrder->title }} ({{ $workOrder->site->client->nom }})
                    </option>
                @endforeach
            </select>
            @error('work_order_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="client_id" class="form-label">Client</label>
            <select class="form-select" id="client_id" name="client_id" required>
                <option value="">Sélectionner un client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}" @selected(old('client_id', $selectedWorkOrder?->site->client_id) == $client->id)>{{ $client->nom }}</option>
                @endforeach
            </select>
            @error('client_id')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="start_date" class="form-label">Date et Heure de début</label>
            <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
        </div>
        <div class="mb-3">
            <label for="end_time" class="form-label">Heure de fin</label>
            <input type="time" class="form-control" id="end_time" name="end_time" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Techniciens</label>
            <div class="row">
                @if(auth()->user()->role === 'technicien')
                    <div class="col-md-4">
                        <p class="form-control-plaintext">{{ auth()->user()->employe?->nom ?? 'Compte sans fiche technicien' }}</p>
                    </div>
                @else
                    @foreach($technicians as $technician)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="technicians[]" value="{{ $technician->id }}" id="tech{{ $technician->id }}" @checked(in_array($technician->id, old('technicians', $selectedWorkOrder?->assigned_employee_id ? [$selectedWorkOrder->assigned_employee_id] : [])))>
                                <label class="form-check-label" for="tech{{ $technician->id }}">{{ $technician->nom }}</label>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
            @error('technicians')<div class="text-danger">{{ $message }}</div>@enderror
        </div>
        <div class="mb-3">
            <label for="reason" class="form-label">Motif de l’intervention</label>
            <select class="form-select" id="reason" name="reason" required>
                <option value="">Sélectionner</option>
                @foreach($reasons as $reason)
                    <option value="{{ $reason }}">{{ $reason }}</option>
                @endforeach
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Composants</label>
            <div class="row">
                @foreach($components as $component)
                    <div class="col-md-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="components[]" value="{{ $component }}" id="comp{{ $loop->index }}">
                            <label class="form-check-label" for="comp{{ $loop->index }}">{{ $component }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="mb-3">
            <label for="work_report" class="form-label">Rapport de travail</label>
            <textarea class="form-control" id="work_report" name="work_report"></textarea>
        </div>
        <div class="mb-3">
            <label for="materials" class="form-label">Fournitures</label>
            <input type="text" class="form-control" id="materials" name="materials">
        </div>
        <div class="mb-3">
            <label for="recommendations" class="form-label">Recommandations</label>
            <input type="text" class="form-control" id="recommendations" name="recommendations">
        </div>
        <div class="mb-3">
            <label for="photo" class="form-label">Photo</label>
            <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
        </div>
        <label class="form-label" for="acknowledged_by">Nom du client ayant confirmé la visite (facultatif)</label>
        <input id="acknowledged_by" name="acknowledged_by" class="form-control mb-3" maxlength="150" value="{{ old('acknowledged_by') }}">
        <button type="submit"  class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
