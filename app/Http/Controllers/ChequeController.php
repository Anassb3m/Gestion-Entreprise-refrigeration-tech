<?php

namespace App\Http\Controllers;

use App\Models\Cheque;
use App\Support\CurrentOrganization;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ChequeController extends Controller
{
    public function index()
    {
        $totalCheques = Cheque::count();
        $totalDebit = Cheque::sum('montant_debit');
        $totalCredit = Cheque::sum('montant_credite');
        $nextCheque = Cheque::where('regle', 0)->orderBy('date')->first();
        $cheques = Cheque::latest()->paginate(15);

        return view('cheque.index', compact('cheques', 'totalCheques', 'totalDebit', 'totalCredit', 'nextCheque'));
    }

    public function create()
    {
        return view('cheque.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'numero' => [
                'required',
                'string',
                Rule::unique('cheques', 'numero')->where(
                    'organization_id',
                    app(CurrentOrganization::class)->id()
                ),
            ],
            'date' => 'required|date',
            'description' => 'nullable|string',
            'facture' => 'nullable|string',
            'beneficiere' => 'nullable|string',
            'montant_debit' => 'nullable|numeric',
            'montant_credite' => 'nullable|numeric',
            'encaisse_le' => 'nullable|date',
            'regle' => 'boolean',
        ]);
        Cheque::create($validated);

        return redirect()->route('cheques.index')->with('success', 'Chèque ajouté avec succès.');
    }

    public function edit(Cheque $cheque)
    {
        return view('cheque.edit', compact('cheque'));
    }

    public function update(Request $request, Cheque $cheque)
    {
        $validated = $request->validate([
            'numero' => [
                'required',
                'string',
                Rule::unique('cheques', 'numero')
                    ->where('organization_id', app(CurrentOrganization::class)->id())
                    ->ignore($cheque->id),
            ],
            'date' => 'required|date',
            'description' => 'nullable|string',
            'facture' => 'nullable|string',
            'beneficiere' => 'nullable|string',
            'montant_debit' => 'nullable|numeric',
            'montant_credite' => 'nullable|numeric',
            'encaisse_le' => 'nullable|date',
            'regle' => 'boolean',
        ]);
        $cheque->update($validated);

        return redirect()->route('cheques.index')->with('success', 'Chèque modifié avec succès.');
    }

    public function destroy(Cheque $cheque)
    {
        $cheque->delete();

        return redirect()->route('cheques.index')->with('success', 'Chèque supprimé avec succès.');
    }
}
