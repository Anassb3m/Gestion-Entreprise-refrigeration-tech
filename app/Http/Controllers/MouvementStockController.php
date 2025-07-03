<?php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use Illuminate\Http\Request;

class MouvementStockController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        // accessible aux managers et techniciens
        $this->middleware('role:manager,technicien');
    }

    public function index()
    {
        $totalMouvements = MouvementStock::count();
        $totalEntree = MouvementStock::sum('entree');
        $totalSortie = MouvementStock::sum('sortie');
        $mouvements = MouvementStock::latest()->paginate(15);
        return view('mouvement_stock.index', compact('mouvements', 'totalMouvements', 'totalEntree', 'totalSortie'));
    }

    public function create()
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $articles = \App\Models\Article::all();
        $clients = \App\Models\Client::all();
        $fournisseurs = \App\Models\Fournisseur::all();
        return view('mouvement_stock.create', compact('articles', 'clients', 'fournisseurs'));
    }

    public function store(Request $request)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'type_operation' => 'required|in:entree,sortie,retour,verification',
            'article_id' => 'nullable|exists:articles,id',
            'responsable' => 'nullable|string',
            'entree' => 'nullable|integer',
            'sortie' => 'nullable|integer',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'client_id' => 'required|exists:clients,id',
            'ville' => 'required|string',
            'numero_rapport' => 'nullable|string',
            'prix_achat' => 'nullable|numeric',
            'prix_vente' => 'nullable|numeric',
        ]);

        $data = $request->only([
            'date', 'type_operation', 'article_id', 'responsable', 'entree', 'sortie', 'fournisseur_id', 'client_id', 'ville', 'numero_rapport', 'prix_achat', 'prix_vente'
        ]);
        $mouvement = MouvementStock::create($data);

        // Update article quantity logic
        if ($request->article_id) {
            $article = \App\Models\Article::find($request->article_id);
            if ($article) {
                if ($request->type_operation === 'entree' || $request->type_operation === 'retour') {
                    $article->quantite += (int) $request->entree;
                } elseif ($request->type_operation === 'sortie') {
                    $article->quantite -= (int) $request->sortie;
                }
                $article->save();
            }
        }
        return redirect()->route('mouvement_stocks.index')->with('success', 'Mouvement ajouté');
    }

    public function edit(MouvementStock $mouvementStock)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }
        $articles = \App\Models\Article::all();
        $clients = \App\Models\Client::all();
        $fournisseurs = \App\Models\Fournisseur::all();
        return view('mouvement_stock.edit', compact('mouvementStock', 'articles', 'clients', 'fournisseurs'));
    }

    public function update(Request $request, MouvementStock $mouvementStock)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $request->validate([
            'date' => 'required|date',
            'type_operation' => 'required|in:entree,sortie,retour,verification',
            'article_id' => 'nullable|exists:articles,id',
            'responsable' => 'nullable|string',
            'entree' => 'nullable|integer',
            'sortie' => 'nullable|integer',
            'fournisseur_id' => 'required|exists:fournisseurs,id',
            'client_id' => 'required|exists:clients,id',
            'ville' => 'required|string',
            'numero_rapport' => 'nullable|string',
            'prix_achat' => 'nullable|numeric',
            'prix_vente' => 'nullable|numeric',
        ]);

        $data = $request->only([
            'date', 'type_operation', 'article_id', 'responsable', 'entree', 'sortie', 'fournisseur_id', 'client_id', 'ville', 'numero_rapport', 'prix_achat', 'prix_vente'
        ]);
        $mouvementStock->update($data);

        // Update article quantity logic (optional: only if article or type/entree/sortie changed)
        if ($request->article_id) {
            $article = \App\Models\Article::find($request->article_id);
            if ($article) {
                // Optionally: recalculate based on difference
                if ($request->type_operation === 'entree' || $request->type_operation === 'retour') {
                    $article->quantite += (int) $request->entree;
                } elseif ($request->type_operation === 'sortie') {
                    $article->quantite -= (int) $request->sortie;
                }
                $article->save();
            }
        }
        return redirect()->route('mouvement_stocks.index')->with('success', 'Mouvement mis à jour');
    }

    public function destroy(MouvementStock $mouvementStock)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        $mouvementStock->delete();
        return redirect()->route('mouvement_stocks.index')->with('success', 'Mouvement supprimé');
    }
}