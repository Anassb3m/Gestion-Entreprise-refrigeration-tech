@extends('layouts.app')
@section('title', 'Articles et stock')
@section('content')
<header class="app-page-header">
    <div>
        <div class="app-eyebrow">Inventaire</div>
        <h1 class="app-page-title">Articles et stock</h1>
        <p class="app-page-description">{{ $totalArticles }} références · Valeur d’achat du stock <b>{{ number_format($totalStockValue ?? 0, 2, ',', ' ') }} DH</b></p>
    </div>
    @if(auth()->user()->role === 'manager')
    <div class="d-flex gap-2">
        <a href="{{ route('mouvement_stocks.index') }}" class="btn btn-outline-secondary">Mouvements</a>
        <a href="{{ route('articles.create') }}" class="btn btn-primary">+ Ajouter un article</a>
    </div>
    @endif
</header>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="card">
    @forelse($articles as $article)
        <article class="record">
            <div><strong>{{ $article->designation }}</strong><small>{{ $article->fournisseur?->nom ?? 'Sans fournisseur' }}</small><details class="auxiliary"><summary>Référence</summary>{{ $article->reference }}</details></div>
            <div><span class="signal {{ $article->quantite <= 0 ? 'danger' : '' }}">{{ $article->quantite }} {{ $article->unite }}</span><small>{{ $article->emplacement ?: 'Emplacement non précisé' }}</small></div>
            <div>Vente {{ number_format($article->prix_vente, 2, ',', ' ') }} DH<small>Achat {{ number_format($article->prix_achat, 2, ',', ' ') }} DH</small></div>
            @if(auth()->user()->role === 'manager')
            <div class="record-actions">
                <a href="{{ route('articles.edit', $article) }}" class="btn btn-outline-primary">Modifier</a>
                <form action="{{ route('articles.destroy', $article) }}" method="POST" onsubmit="return confirm('Supprimer cet article ?')">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-outline-danger">Supprimer</button>
                </form>
            </div>
            @endif
        </article>
    @empty
        <p class="p-4 mb-0">Ajoutez un premier article pour suivre le stock.</p>
    @endforelse
</div>
@if($lastModified)
    <p class="small text-muted mt-3">Dernière modification · {{ $lastModified->designation }} · {{ $lastModified->updated_at?->format('d/m/Y H:i') }}</p>
@endif
{{ $articles->links() }}
@endsection
