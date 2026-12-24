<?php

namespace App\Http\Controllers;

use App\Models\MouvementStock;
use App\Rules\ExistsInCurrentOrganization;
use App\Services\StockMovementService;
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
        $usage = \App\Models\JobPart::query();
        if (request()->user()->role === 'technicien') {
            $usage->whereHas('workOrder', fn ($query) => $query->where('assigned_employee_id', request()->user()->employe_id ?? 0));
        }
        $parts = (clone $usage)->with('workOrder')->latest()->paginate(10, ['*'], 'parts');
        $totalMouvements = MouvementStock::count() + $parts->total();
        $totalEntree = MouvementStock::sum('entree');
        $totalSortie = MouvementStock::sum('sortie') + $usage->sum('quantite');
        $mouvements = MouvementStock::latest()->paginate(15);

        return view('mouvement_stock.index', compact('parts', 'mouvements', 'totalMouvements', 'totalEntree', 'totalSortie'));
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

        $validated = $request->validate([
            'date' => 'required|date',
            'type_operation' => 'required|in:entree,sortie,retour,verification',
            'article_id' => ['nullable', new ExistsInCurrentOrganization('articles')],
            'responsable' => 'nullable|string',
            'entree' => 'nullable|integer|min:1|required_if:type_operation,entree,retour|prohibited_unless:type_operation,entree,retour',
            'sortie' => 'nullable|integer|min:1|required_if:type_operation,sortie|prohibited_unless:type_operation,sortie',
            'fournisseur_id' => ['required', new ExistsInCurrentOrganization('fournisseurs')],
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
            'ville' => 'required|string',
            'numero_rapport' => 'nullable|string',
            'prix_achat' => 'nullable|numeric',
            'prix_vente' => 'nullable|numeric',
        ]);

        app(StockMovementService::class)->create($validated);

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

        $validated = $request->validate([
            'date' => 'required|date',
            'type_operation' => 'required|in:entree,sortie,retour,verification',
            'article_id' => ['nullable', new ExistsInCurrentOrganization('articles')],
            'responsable' => 'nullable|string',
            'entree' => 'nullable|integer|min:1|required_if:type_operation,entree,retour|prohibited_unless:type_operation,entree,retour',
            'sortie' => 'nullable|integer|min:1|required_if:type_operation,sortie|prohibited_unless:type_operation,sortie',
            'fournisseur_id' => ['required', new ExistsInCurrentOrganization('fournisseurs')],
            'client_id' => ['required', new ExistsInCurrentOrganization('clients')],
            'ville' => 'required|string',
            'numero_rapport' => 'nullable|string',
            'prix_achat' => 'nullable|numeric',
            'prix_vente' => 'nullable|numeric',
        ]);

        app(StockMovementService::class)->update($mouvementStock, $validated);

        return redirect()->route('mouvement_stocks.index')->with('success', 'Mouvement mis à jour');
    }

    public function destroy(MouvementStock $mouvementStock)
    {
        if (auth()->user()->role !== 'manager') {
            abort(403);
        }

        app(StockMovementService::class)->delete($mouvementStock);

        return redirect()->route('mouvement_stocks.index')->with('success', 'Mouvement supprimé');
    }
}
