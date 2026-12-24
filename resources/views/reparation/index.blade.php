@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Réparations</h1></header>
                <div class="card-body bg-white">
                    <a href="{{ route('reparations.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter une Réparation</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>Employé</th>
                                    <th>Opération</th>
                                    <th>Technicien</th>
                                    <th>Date</th>
                                    <th>Débit</th>
                                    <th>Crédit</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($reparations as $reparation)
                                <tr>
                                    <td>{{ $reparation->employe->nom ?? '' }}</td>
                                    <td>{{ $reparation->operation }}</td>
                                    <td>{{ $reparation->technicien }}</td>
                                    <td>{{ $reparation->date ? $reparation->date->format('Y-m-d') : '' }}</td>
                                    <td>{{ $reparation->debit }}</td>
                                    <td>{{ $reparation->credit }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('reparations.edit', $reparation) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('reparations.destroy', $reparation) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cette réparation ?')">Supprimer</button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
