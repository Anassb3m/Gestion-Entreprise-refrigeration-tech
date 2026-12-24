<?php

namespace App\Http\Controllers;

use App\Models\BonCommande;
use App\Models\Trimestre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class BonCommandeController extends Controller
{
    public function index()
    {
        $bonCommandes = BonCommande::with(['trimestre'])->orderByDesc('date')->get();

        return view('bon_commandes.index', compact('bonCommandes'));
    }

    public function create()
    {
        $trimestres = Trimestre::all();

        return view('bon_commandes.create', compact('trimestres'));
    }

    public function store(Request $request)
    {
        app(\App\Services\CommercialDocument::class)->save($request, new BonCommande, 'BC');

        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande ajouté avec succès.');
    }

    public function edit(BonCommande $bonCommande)
    {
        $trimestres = Trimestre::all();
        $bonCommande->load('products');

        return view('bon_commandes.edit', compact('bonCommande', 'trimestres'));
    }

    public function update(Request $request, BonCommande $bonCommande)
    {
        app(\App\Services\CommercialDocument::class)->save($request, $bonCommande, 'BC');

        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande modifié avec succès.');
    }

    public function destroy(BonCommande $bonCommande)
    {
        $bonCommande->delete();

        return redirect()->route('bon_commandes.index')->with('success', 'Bon de commande supprimé avec succès.');
    }

    public function show(BonCommande $bonCommande)
    {
        $bonCommande->load(['trimestre', 'products']);

        return view('bon_commandes.show', compact('bonCommande'));
    }

    public function download($id)
    {
        $bonCommande = BonCommande::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('bon_commandes.pdf', ['bonCommande' => $bonCommande]);

        return $pdf->download('bon_commande_'.$bonCommande->id.'.pdf');
    }
}
