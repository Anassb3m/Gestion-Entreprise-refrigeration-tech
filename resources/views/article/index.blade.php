@extends('layouts.app')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-12">
            <div class="card shadow border-0 animate__animated animate__fadeIn">
                <div class="card-header bg-primary text-white fw-bold fs-4 text-center">
                    <i class="bi bi-box-seam"></i> Liste des Articles
                </div>
                <div class="card-body bg-light">
                    <a href="{{ route('articles.create') }}" class="btn btn-primary mb-3"><i class="bi bi-plus-circle"></i> Ajouter un Article</a>
                    
                    <div class="row mb-4">
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Nombre d'articles</h6>
                                    <h3 class="fw-bold">{{ $totalArticles }}</h3>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Dernier modifié</h6>
                                    <div class="fw-bold">{{ $lastModified ? $lastModified->designation : '-' }}</div>
                                    <div class="small text-muted">{{ $lastModified ? $lastModified->updated_at->format('d/m/Y H:i') : '-' }}</div>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="card shadow-sm border-0">
                                <div class="card-body text-center">
                                    <h6 class="text-muted">Valeur totale du stock</h6>
                                    <h3 class="fw-bold">{{ number_format($totalStockValue, 2) }} DH</h3>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>#</th>
                                    <th>Référence</th>
                                    <th>Désignation</th>
                                    <th>Unité</th>
                                    <th>Prix Achat</th>
                                    <th>Prix Vente</th>
                                    <th>Quantité</th>
                                    <th>Emplacement</th>
                                    <th>Fournisseur</th>
                                    <th class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($articles as $article)
                                <tr>
                                    <td>{{ $article->id }}</td>
                                    <td>{{ $article->reference }}</td>
                                    <td>{{ $article->designation }}</td>
                                    <td>{{ $article->unite }}</td>
                                    <td>{{ number_format($article->prix_achat, 2) }}</td>
                                    <td>{{ number_format($article->prix_vente, 2) }}</td>
                                    <td>{{ $article->quantite }}</td>
                                    <td>
                                        @if($article->emplacement)
                                            {{ $article->emplacement }}
                                        @else
                                            <span class="badge bg-secondary">N/A</span>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $article->fournisseur ? $article->fournisseur->nom : '-' }}
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('articles.edit', $article) }}" class="btn btn-warning btn-sm"><i class="bi bi-pencil"></i></a>
                                        <form action="{{ route('articles.destroy', $article) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Supprimer cet article ?')"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    @if($articles->hasPages())
                        <div class="d-flex justify-content-center mt-3">
                            {{ $articles->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
