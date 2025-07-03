<?php
namespace App\Http\Controllers;

use App\Models\BonLivraison;
use App\Models\Trimestre;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BonLivraisonController extends Controller
{
    public function index() {
        $bonLivraisons = BonLivraison::with(['trimestre'])->orderByDesc('date')->get();
        return view('bon_livraisons.index', compact('bonLivraisons'));
    }
    public function create() {
        $trimestres = Trimestre::all();
        return view('bon_livraisons.create', compact('trimestres'));
    }
    public function store(Request $request) {
        $validated = $request->validate([
            'trimestre_id' => 'required|exists:trimestres,id',
            'date' => 'required|date',
            'nom_client' => 'required|string',
            'adresse_client' => 'required|string',
            'ice_client' => 'required|string',
            'total' => 'required|numeric',
        ]);
        $validated['numero'] = 'BL' . now()->format('Ym') . rand(100,999);
        $bonLivraison = BonLivraison::create($validated);
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $bonLivraison->products()->create($product);
                }
            }
        }
        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison ajouté avec succès.');
    }
    public function edit(BonLivraison $bonLivraison) {
        $trimestres = Trimestre::all();
        $bonLivraison->load('products');
        return view('bon_livraisons.edit', compact('bonLivraison', 'trimestres'));
    }
    public function update(Request $request, BonLivraison $bonLivraison) {
        $validated = $request->validate([
            'trimestre_id' => 'required|exists:trimestres,id',
            'date' => 'required|date',
            'nom_client' => 'required|string',
            'adresse_client' => 'required|string',
            'ice_client' => 'required|string',
            'total' => 'required|numeric',
        ]);
        $bonLivraison->update($validated);
        $bonLivraison->products()->delete();
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $bonLivraison->products()->create($product);
                }
            }
        }
        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison modifié avec succès.');
    }
    public function destroy(BonLivraison $bonLivraison) {
        $bonLivraison->delete();
        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison supprimé avec succès.');
    }
    public function show(BonLivraison $bonLivraison) {
        $bonLivraison->load(['trimestre', 'products']);
        return view('bon_livraisons.show', compact('bonLivraison'));
    }
    public function download($id) {
        $bonLivraison = BonLivraison::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('bon_livraisons.pdf', [ 'bonLivraison' => $bonLivraison ]);
        return $pdf->download('bon_livraison_'.$bonLivraison->id.'.pdf');
    }
}
