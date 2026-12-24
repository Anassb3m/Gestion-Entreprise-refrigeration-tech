<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Trimestre;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class FactureController extends Controller
{
    public function index()
    {
        $factures = Facture::with(['trimestre', 'payments'])->orderByDesc('date')->get();

        return view('factures.index', compact('factures'));
    }

    public function create()
    {
        $trimestres = Trimestre::all();

        return view('factures.create', compact('trimestres'));
    }

    public function store(Request $request)
    {
        app(\App\Services\CommercialDocument::class)->save($request, new Facture, 'BRO');

        return redirect()->route('factures.index')->with('success', 'Brouillon enregistré. Ouvrez-le pour valider la facture.');
    }

    public function edit(Facture $facture)
    {
        abort_unless($facture->stage === 'draft', 403);
        $trimestres = Trimestre::all();
        $facture->load('products');

        return view('factures.edit', compact('facture', 'trimestres'));
    }

    public function update(Request $request, Facture $facture)
    {
        app(\App\Services\CommercialDocument::class)->save($request, $facture, 'BRO');

        return redirect()->route('factures.index')->with('success', 'Facture modifiée avec succès.');
    }

    public function transition(Request $request, Facture $facture)
    {
        $data = $request->validate([
            'action' => 'required|in:confirm,cancel,credit',
            'reason' => 'required_unless:action,confirm|nullable|string|max:255',
        ]);
        $result = DB::transaction(function () use ($facture, $data, $request) {
            $bill = Facture::lockForUpdate()->findOrFail($facture->id);
            if ($data['action'] === 'confirm') {
                abort_unless($bill->stage === 'draft', 409);
                $bill->stage = 'issued';
                $bill->numero = \App\Services\CommercialDocument::number($bill, 'FAC');
                $bill->issuer = $request->user()->organization->issuer();
                $bill->save();

                return $bill;
            }
            $bill->correction_reason = $data['reason'];
            $bill->corrected_at = now();
            if ($data['action'] === 'cancel') {
                abort_unless($bill->stage === 'draft', 409);
                $bill->stage = 'canceled';
                $bill->save();

                return $bill;
            }
            abort_unless($bill->stage === 'issued', 409);
            if ($bill->payments()->exists() || \App\Models\EncaissementClient::where('facture_associee', $bill->numero)->exists()) {
                throw ValidationException::withMessages(['reason' => 'Un paiement existe déjà. Un remboursement nécessite une vérification manuelle.']);
            }
            $bill->stage = 'credited';
            $bill->save();
            $date = now($request->user()->organization->timezone);
            $quarter = Trimestre::firstOrCreate(['annee' => $date->year, 'numero' => $date->quarter], ['nom' => "T{$date->quarter} {$date->year}"]);
            $credit = $bill->replicate(['work_order_id']);
            $credit->original_id = $bill->id;
            $credit->stage = 'credit';
            $credit->date = $date->toDateString();
            $credit->trimestre_id = $quarter->id;
            $credit->numero = (string) Str::uuid();
            $credit->total = -$bill->total;
            $credit->save();
            $credit->update(['numero' => \App\Services\CommercialDocument::number($credit, 'AV')]);
            foreach ($bill->products as $product) {
                $credit->products()->save($product->replicate());
            }

            return $credit;
        });

        return redirect()->route('factures.show', $result);
    }

    public function destroy(Facture $facture)
    {
        abort_unless($facture->stage === 'draft', 403);
        DB::transaction(function () use ($facture) {
            $locked = Facture::lockForUpdate()->findOrFail($facture->id);
            abort_unless($locked->stage === 'draft', 403);
            $locked->delete();
        });

        return redirect()->route('factures.index')->with('success', 'Facture supprimée avec succès.');
    }

    public function show(Facture $facture)
    {
        $facture->load(['trimestre', 'products']);

        return view('factures.show', compact('facture'));
    }

    public function download($id)
    {
        $facture = Facture::with(['trimestre', 'products'])->findOrFail($id);
        $pdf = Pdf::loadView('facture.pdf', ['facture' => $facture]);

        return $pdf->download('facture_'.$facture->id.'.pdf');
    }
}
