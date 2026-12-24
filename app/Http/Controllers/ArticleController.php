<?php

namespace App\Http\Controllers;

use App\Models\Article;
use App\Rules\ExistsInCurrentOrganization;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        // Analytics
        $totalArticles = Article::count();
        $lastModified = Article::latest('updated_at')->first();
        $totalStockValue = Article::selectRaw('SUM(prix_achat * quantite) as total')->value('total');
        // Pagination
        $articles = Article::with('fournisseur')->latest()->paginate(15);

        return view('article.index', compact('articles', 'totalArticles', 'lastModified', 'totalStockValue'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        // Pass fournisseurs for dropdown selection
        $fournisseurs = \App\Models\Fournisseur::all();

        return view('article.create', compact('fournisseurs'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $data = $request->validate([
            'reference' => 'nullable|string|max:255',
            'designation' => 'required|string',
            'unite' => 'required|string',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'fournisseur_id' => ['nullable', new ExistsInCurrentOrganization('fournisseurs')],
            'quantite' => 'required|integer',
            'emplacement' => 'nullable|string',
        ]);

        $data['reference'] ??= 'ART-'.strtoupper(\Illuminate\Support\Str::random(10));
        Article::create($data);

        return redirect()->route('articles.index')->with('success', 'Article ajouté');
    }

    public function edit(Article $article)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $fournisseurs = \App\Models\Fournisseur::all();

        return view('article.edit', compact('article', 'fournisseurs'));
    }

    public function update(Request $request, Article $article)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $data = $request->validate([
            'reference' => 'nullable|string|max:255',
            'designation' => 'required|string',
            'unite' => 'required|string',
            'prix_achat' => 'required|numeric',
            'prix_vente' => 'required|numeric',
            'fournisseur_id' => ['nullable', new ExistsInCurrentOrganization('fournisseurs')],
            'quantite' => 'required|integer',
            'emplacement' => 'nullable|string',
        ]);

        $data['reference'] ??= $article->reference;
        $article->update($data);

        return redirect()->route('articles.index')->with('success', 'Article mis à jour');
    }

    public function destroy(Article $article)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $article->delete();

        return redirect()->route('articles.index')->with('success', 'Article supprimé');
    }
}
