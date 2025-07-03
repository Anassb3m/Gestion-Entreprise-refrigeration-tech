@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-cash-coin"></i> Liste des Chèques
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('cheques.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Chèque</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Numéro</th>
                                    <th>Montant</th>
                                    <th>Date d'échéance</th>
                                    <th>Client</th>
                                    <th>Status</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($cheques as $cheque)
                                <tr>
                                    <td>{{ $cheque->id }}</td>
                                    <td>{{ $cheque->numero }}</td>
                                    <td>{{ $cheque->montant }}</td>
                                    <td>{{ $cheque->date_echeance }}</td>
                                    <td>{{ $cheque->client->nom ?? '' }}</td>
                                    <td>{{ $cheque->status }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('cheques.edit', $cheque) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('cheques.destroy', $cheque) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce chèque ?')"><i class="bi bi-trash"></i></button>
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
