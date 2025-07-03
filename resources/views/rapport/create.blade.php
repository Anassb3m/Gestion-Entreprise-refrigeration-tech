@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h1>Créer un Rapport d'Intervention</h1>
    <form action="{{ route('rapport.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="client_id" class="form-label">Client</label>
            <select class="form-select" id="client_id" name="client_id" required>
                <option value="">Sélectionner un client</option>
                @foreach($clients as $client)
                    <option value="{{ $client->id }}">{{ $client->nom }}</option>
                @endforeach
            </select>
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
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="technicians[]" value="{{ auth()->user()->id }}" id="tech{{ auth()->user()->id }}" checked readonly>
                            <label class="form-check-label" for="tech{{ auth()->user()->id }}">{{ auth()->user()->username }}</label>
                        </div>
                    </div>
                @else
                    @foreach($technicians as $technician)
                        <div class="col-md-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="technicians[]" value="{{ $technician->id }}" id="tech{{ $technician->id }}">
                                <label class="form-check-label" for="tech{{ $technician->id }}">{{ $technician->nom }}</label>
                            </div>
                        </div>
                    @endforeach
                @endif
            </div>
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
            <input type="file" class="form-control" id="photo" name="photo">
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</div>
@endsection
