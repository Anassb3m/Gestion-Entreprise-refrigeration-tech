@extends('layouts.app')

@section('content')
<div class="container-fluid px-0">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card legacy-panel">
                <header class="legacy-heading"><h1>Chèques</h1></header>
                <div class="card-body bg-white">
                    <a href="{{ route('cheques.create') }}" class="btn btn-primary mb-3"><x-symbol name="plus"/> Ajouter un Chèque</a>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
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
                                    <td>{{ $cheque->numero }}</td>
                                    <td>{{ $cheque->montant }}</td>
                                    <td>{{ $cheque->date_echeance }}</td>
                                    <td>{{ $cheque->client->nom ?? '' }}</td>
                                    <td>{{ $cheque->status }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('cheques.edit', $cheque) }}" class="btn btn-warning btn-sm">Modifier</a>
                                        <form action="{{ route('cheques.destroy', $cheque) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer ce chèque ?')">Supprimer</button>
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
