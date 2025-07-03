<?php
namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Trimestre;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class FactureController extends Controller
{
    public function index() {
        $factures = Facture::with(['trimestre'])->orderByDesc('date')->get();
        return view('factures.index', compact('factures'));
    }

    public function create() {
        $trimestres = Trimestre::all();
        return view('factures.create', compact('trimestres'));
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
        $validated['numero'] = 'F' . now()->format('Ym') . rand(100,999); // Simple auto-number
        $facture = Facture::create($validated);
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $facture->products()->create($product);
                }
            }
        }
        return redirect()->route('factures.index')->with('success', 'Facture ajoutée avec succès.');
    }

    public function edit(Facture $facture) {
        $trimestres = Trimestre::all();
        $facture->load('products');
        return view('factures.edit', compact('facture', 'trimestres'));
    }

    public function update(Request $request, Facture $facture) {
        $validated = $request->validate([
            'trimestre_id' => 'required|exists:trimestres,id',
            'date' => 'required|date',
            'nom_client' => 'required|string',
            'adresse_client' => 'required|string',
            'ice_client' => 'required|string',
            'total' => 'required|numeric',
        ]);
        $facture->update($validated);
        $facture->products()->delete();
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $facture->products()->create($product);
                }
            }
        }
        return redirect()->route('factures.index')->with('success', 'Facture modifiée avec succès.');
    }

    public function destroy(Facture $facture) {
        $facture->delete();
        return redirect()->route('factures.index')->with('success', 'Facture supprimée avec succès.');
    }

    public function show(Facture $facture) {
        $facture->load(['trimestre', 'products']);
        return view('factures.show', compact('facture'));
    }

    public function download($id) {
        $facture = Facture::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('facture.pdf', [ 'facture' => $facture ]);
        return $pdf->download('facture_'.$facture->id.'.pdf');
    }

}