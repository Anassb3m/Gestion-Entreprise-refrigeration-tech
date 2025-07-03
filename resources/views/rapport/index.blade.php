@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow border-0 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
            <i class="bi bi-journal-text"></i> Liste des Rapports
        </div>
        <div class="card-body bg-light">
            @if(auth()->user()->role === 'manager' || auth()->user()->role === 'technicien')
                <a href="{{ route('rapport.create') }}" class="btn btn-success mb-3">
                    <i class="bi bi-plus-circle"></i> Créer un Rapport
                </a>
            @endif
            <div class="table-responsive" style="min-height:400px;">
                <table class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Client</th>
                            <th>Date début</th>
                            <th>Heure fin</th>
                            <th>Techniciens</th>
                            <th>Motif</th>
                            <th>Composants</th>
                            <th>Rapport de travail</th>
                            <th>Fournitures</th>
                            <th>Recommandations</th>
                            <th>Créé par</th>
                            <th>Photo</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rapports as $rapport)
                        <tr>
                            <td>{{ $rapport->client->nom ?? '' }}</td>
                            <td>{{ $rapport->start_date ? $rapport->start_date->format('Y-m-d H:i') : '' }}</td>
                            <td>{{ $rapport->end_time }}</td>
                            <td>
                                @foreach($rapport->technicians as $tech)
                                    <span class="badge bg-info">{{ $tech->nom }}</span>
                                @endforeach
                            </td>
                            <td>{{ $rapport->reason }}</td>
                            <td>
                                @if($rapport->components)
                                    {{ is_array($rapport->components) ? implode(', ', $rapport->components) : $rapport->components }}
                                @endif
                            </td>
                            <td>{{ $rapport->work_report }}</td>
                            <td>{{ $rapport->materials }}</td>
                            <td>{{ $rapport->recommendations }}</td>
                            <td>{{ $rapport->creator->nom ?? '' }}</td>
                            <td>
                                @if($rapport->photo)
                                    <img src="{{ asset('storage/' . $rapport->photo) }}" alt="Photo" style="max-width:80px;max-height:80px;">
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('rapport.show', $rapport) }}" class="btn btn-primary btn-sm"><i class="bi bi-eye"></i></a>
                                <a href="{{ route('rapport.pdf', $rapport) }}" class="btn btn-secondary btn-sm"><i class="bi bi-file-earmark-pdf"></i></a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="12" class="text-center text-muted">Aucun rapport trouvé.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
