<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\WorkOrder;
use App\Services\JobBilling;
use Illuminate\Http\Request;

class JobBillingController extends Controller
{
    private const MONEY = ['required', 'regex:/^[0-9]{1,13}([.][0-9]{1,2})?$/D'];

    public function parts(Request $request, WorkOrder $workOrder, JobBilling $billing)
    {
        $this->authorize('view', $workOrder);
        $data = $request->validate(['article_id' => 'required|integer', 'quantity' => 'required|integer|min:1|max:2147483647']);
        $billing->consume($workOrder, $data['article_id'], $data['quantity'], $request->user());

        return back()->with('success', 'Sortie de stock enregistrée.');
    }

    public function draft(Request $request, WorkOrder $workOrder, JobBilling $billing)
    {
        $data = $request->validate(['vat' => 'sometimes|required|numeric|between:0,100|decimal:0,2', 'labor' => self::MONEY, 'ice' => 'required|string|max:255']);
        $billing->prepare($workOrder, JobBilling::cents($data['labor']), $data['ice'], (int) round(($data['vat'] ?? $request->user()->organization->issuer()['vat']) * 100));

        return back()->with('success', 'Brouillon enregistré. Vérifiez le total avant de confirmer.');
    }

    public function issue(Request $request, WorkOrder $workOrder, JobBilling $billing)
    {
        $data = $request->validate(['expected' => 'required|integer|min:1', 'ice' => 'required|string']);
        $bill = $billing->issue($workOrder, $request->user(), $data['expected'], $data['ice']);

        return redirect()->route('factures.show', $bill);
    }

    public function payment(Request $request, Facture $facture, JobBilling $billing)
    {
        $data = $request->validate(['amount' => self::MONEY, 'balance' => 'required|integer|min:1']);
        $billing->collect($facture, JobBilling::cents($data['amount']), $data['balance'], $request->user());

        return redirect()->route('factures.show', $facture)->with('success', 'Paiement enregistré.');
    }
}
