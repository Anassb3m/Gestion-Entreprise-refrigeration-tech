@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="card shadow border-0 animate__animated animate__fadeIn">
        <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
            <i class="bi bi-list-task"></i> Liste des Tâches
        </div>
        <div class="card-body bg-light">
            @if(auth()->user()->role === 'manager')
                <a href="{{ route('tache_plannings.create') }}" class="btn btn-success mb-3">
                    <i class="bi bi-plus-circle"></i> Ajouter une Tâche
                </a>
            @endif

            @if(auth()->user()->role !== 'technicien')
            <div class="row mb-4">
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Nombre de tâches</h6>
                            <h3 class="fw-bold">{{ $totalTaches }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Tâches terminées</h6>
                            <h3 class="fw-bold">{{ $tachesTerminees }}</h3>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="card shadow-sm border-0">
                        <div class="card-body text-center">
                            <h6 class="text-muted">Tâches en cours</h6>
                            <h3 class="fw-bold">{{ $tachesEnCours }}</h3>
                        </div>
                    </div>
                </div>
            </div>
            @endif

            <div class="table-responsive" style="min-height:400px;">
                <table class="table table-hover align-middle w-100">
                    <thead class="table-light">
                        <tr>
                            <th>Date</th>
                            <th>Client</th>
                            <th>Lieu</th>
                            <th>Technicien</th>
                            <th>Tâche</th>
                            <th>Statut</th>
                            <th class="text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($taches as $tache)
                        <tr>
                            <td>{{ $tache->date ? $tache->date->format('Y-m-d') : '' }}</td>
                            <td>{{ $tache->client }}</td>
                            <td>{{ $tache->lieu }}</td>
                            <td>{{ $tache->technicien }}</td>
                            <td>{{ $tache->tache }}</td>
                            <td>
                                @if($tache->statut === 'Terminé')
                                    <span class="badge bg-success">Terminé</span>
                                @elseif($tache->statut === 'En cours')
                                    <span class="badge bg-warning text-dark">En cours</span>
                                @else
                                    <span class="badge bg-secondary">{{ $tache->statut ?? 'N/A' }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                @if(auth()->user()->role === 'technicien' && $tache->statut !== 'Terminé')
                                    <form action="{{ route('tache_plannings.finish', $tache->id) }}" method="POST" style="display:inline-block">
                                        @csrf
                                        <button type="submit" class="btn btn-success btn-sm" onclick="return confirm('Marquer cette tâche comme terminée ?')">
                                            <i class="bi bi-check-circle"></i> Terminer
                                        </button>
                                    </form>
                                @endif
                                @if(auth()->user()->role === 'manager')
                                    <a href="{{ route('tache_plannings.edit', $tache) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                    <form action="{{ route('tache_plannings.destroy', $tache) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette tâche ?')"><i class="bi bi-trash"></i></button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">Aucune tâche trouvée.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($taches->hasPages())
                <div class="d-flex justify-content-center mt-3">
                    {{ $taches->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
