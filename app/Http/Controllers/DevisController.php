<?php
namespace App\Http\Controllers;

use App\Models\Devis;
use App\Models\Trimestre;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class DevisController extends Controller
{
    public function index() {
        $devis = Devis::with(['trimestre'])->orderByDesc('date')->get();
        return view('devis.index', compact('devis'));
    }
    public function create() {
        $trimestres = Trimestre::all();
        return view('devis.create', compact('trimestres'));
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
        $validated['numero'] = 'D' . now()->format('Ym') . rand(100,999);
        $devis = Devis::create($validated);
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $devis->products()->create($product);
                }
            }
        }
        return redirect()->route('devis.index')->with('success', 'Devis ajouté avec succès.');
    }
    public function edit(Devis $devis) {
        $trimestres = Trimestre::all();
        $devis->load('products');
        return view('devis.edit', compact('devis', 'trimestres'));
    }
    public function update(Request $request, Devis $devis) {
        $validated = $request->validate([
            'trimestre_id' => 'required|exists:trimestres,id',
            'date' => 'required|date',
            'nom_client' => 'required|string',
            'adresse_client' => 'required|string',
            'ice_client' => 'required|string',
            'total' => 'required|numeric',
        ]);
        $devis->update($validated);
        $devis->products()->delete();
        if ($request->has('products')) {
            foreach ($request->products as $product) {
                if (!empty($product['designation'])) {
                    $devis->products()->create($product);
                }
            }
        }
        return redirect()->route('devis.index')->with('success', 'Devis modifié avec succès.');
    }
    public function destroy(Devis $devis) {
        $devis->delete();
        return redirect()->route('devis.index')->with('success', 'Devis supprimé avec succès.');
    }
    public function show(Devis $devis) {
        $devis->load(['trimestre', 'products']);
        return view('devis.show', compact('devis'));
    }
    public function download($id) {
        $devis = Devis::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('devis.pdf', [ 'devis' => $devis ]);
        return $pdf->download('devis_'.$devis->id.'.pdf');
    }
}
