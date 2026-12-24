<?php

namespace App\Http\Controllers;

use App\Models\BonLivraison;
use App\Models\Trimestre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BonLivraisonController extends Controller
{
    public function index()
    {
        $bonLivraisons = BonLivraison::with(['trimestre'])->orderByDesc('date')->get();

        return view('bon_livraisons.index', compact('bonLivraisons'));
    }

    public function create()
    {
        $trimestres = Trimestre::all();

        return view('bon_livraisons.create', compact('trimestres'));
    }

    public function store(Request $request)
    {
        app(\App\Services\CommercialDocument::class)->save($request, new BonLivraison, 'BL');

        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison ajouté avec succès.');
    }

    public function edit(BonLivraison $bonLivraison)
    {
        $trimestres = Trimestre::all();
        $bonLivraison->load('products');

        return view('bon_livraisons.edit', compact('bonLivraison', 'trimestres'));
    }

    public function update(Request $request, BonLivraison $bonLivraison)
    {
        app(\App\Services\CommercialDocument::class)->save($request, $bonLivraison, 'BL');

        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison modifié avec succès.');
    }

    public function destroy(BonLivraison $bonLivraison)
    {
        $bonLivraison->delete();

        return redirect()->route('bon_livraisons.index')->with('success', 'Bon de livraison supprimé avec succès.');
    }

    public function show(BonLivraison $bonLivraison)
    {
        $bonLivraison->load(['trimestre', 'products']);

        return view('bon_livraisons.show', compact('bonLivraison'));
    }

    public function download($id)
    {
        $bonLivraison = BonLivraison::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('bon_livraisons.pdf', ['bonLivraison' => $bonLivraison]);

        return $pdf->download('bon_livraison_'.$bonLivraison->id.'.pdf');
    }
}
