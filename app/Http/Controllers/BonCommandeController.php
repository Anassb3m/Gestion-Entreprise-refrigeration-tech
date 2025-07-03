<?php
namespace App\Http\Controllers;

use App\Models\BonCommande;
use App\Models\Trimestre;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class BonCommandeController extends Controller
{
    public function index() {
        $bonCommandes = BonCommande::with(['trimestre'])->orderByDesc('date')->get();
        return view('bon_commandes.index', compact('bonCommandes'));
    }
    public function create() {
        $trimestres = Trimestre::all();
        return view('bon_commandes.create', compact('trimestres'));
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
        $validated['numero'] = 'BC' . now()->format('Ym') . rand(100,999);
        $bonCommande = BonCommande::create($validated);
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $bonCommande->products()->create($product);
                }
            }
        }
        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande ajouté avec succès.');
    }
    public function edit(BonCommande $bonCommande) {
        $trimestres = Trimestre::all();
        $bonCommande->load('products');
        return view('bon_commandes.edit', compact('bonCommande', 'trimestres'));
    }
    public function update(Request $request, BonCommande $bonCommande) {
        $validated = $request->validate([
            'trimestre_id' => 'required|exists:trimestres,id',
            'date' => 'required|date',
            'nom_client' => 'required|string',
            'adresse_client' => 'required|string',
            'ice_client' => 'required|string',
            'total' => 'required|numeric',
        ]);
        $bonCommande->update($validated);
        $bonCommande->products()->delete();
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $bonCommande->products()->create($product);
                }
            }
        }
        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande modifié avec succès.');
    }
    public function destroy(BonCommande $bonCommande) {
        $bonCommande->delete();
        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande supprimé avec succès.');
    }
    public function show(BonCommande $bonCommande) {
        $bonCommande->load(['trimestre', 'products']);
        return view('bon_commandes.show', compact('bonCommande'));
    }
    public function download($id) {
        $bonCommande = BonCommande::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('bon_commandes.pdf', [ 'bonCommande' => $bonCommande ]);
        return $pdf->download('bon_commande_'.$bonCommande->id.'.pdf');
    }
}
