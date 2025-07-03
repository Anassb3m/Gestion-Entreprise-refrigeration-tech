@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-receipt"></i> Liste des Bons de Commande
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('bon_commandes.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Bon de Commande</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Numéro</th>
                                    <th>Date</th>
                                    <th>Client</th>
                                    <th>Total</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($bonCommandes as $bc)
                                <tr>
                                    <td>{{ $bc->id }}</td>
                                    <td>{{ $bc->numero }}</td>
                                    <td>{{ $bc->date->format('d/m/Y') }}</td>
                                    <td>{{ $bc->nom_client }}</td>
                                    <td>{{ $bc->total }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('bon_commandes.show', $bc) }}" class="btn btn-info btn-sm"><i class="bi bi-eye"></i></a>
                                        <a href="{{ route('bon_commandes.edit', $bc) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <a href="{{ route('bon_commandes.download', $bc) }}" class="btn btn-success btn-sm"><i class="bi bi-download"></i></a>
                                        <form action="{{ route('bon_commandes.destroy', $bc) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce bon de commande ?')"><i class="bi bi-trash"></i></button>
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
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
