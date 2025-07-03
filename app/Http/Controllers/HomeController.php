<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        // Main document counts
        $facturesCount = \App\Models\Facture::count();
        $devisCount = \App\Models\Devis::count();
        $bcCount = \App\Models\BonCommande::count();
        $blCount = \App\Models\BonLivraison::count();
        // Employés
        $employesCount = \App\Models\Employe::count();
        // Encaissement total
        $encaissementTotal = \App\Models\EncaissementClient::sum('montant_debit') + \App\Models\Cheque::whereNotNull('montant_credite')->sum('montant_credite');
        // Décaissement total
        $decaissementTotal = \App\Models\Cheque::whereNotNull('montant_debit')->sum('montant_debit') + \App\Models\OperationCaisse::where('type', 'décaissement')->sum('montant');
        // Prochain chèque à encaisser
        $nextCheque = \App\Models\Cheque::where('regle', false)->whereNotNull('encaisse_le')->orderBy('encaisse_le')->first();
        // Consommation mensuelle de gazoil (12 derniers mois)
        $gazoilMonthly = \App\Models\Gazoil::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(montant) as total')
            ->whereNotNull('date')
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('year DESC, month DESC')
            ->take(12)
            ->get();
        // Revenus mensuels (Factures)
        $monthlyRevenue = \App\Models\Facture::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(total) as total')
            ->whereNotNull('date')
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('year DESC, month DESC')
            ->take(12)
            ->get();
        // Top clients (by total factures)
        $topClients = \App\Models\Facture::selectRaw('nom_client, SUM(total) as total')
            ->groupBy('nom_client')->orderByDesc('total')->take(5)->get();
        // Top produits (by quantity sold)
        $topProducts = \App\Models\FactureProduct::selectRaw('designation, SUM(quantite) as qty')
            ->groupBy('designation')->orderByDesc('qty')->take(5)->get();
        // Cheque analytics (same as cheque index)
        $totalCheques = \App\Models\Cheque::count();
        $totalDebit = \App\Models\Cheque::sum('montant_debit');
        $totalCredit = \App\Models\Cheque::sum('montant_credite');
        $nextCheque = \App\Models\Cheque::where('regle', 0)->orderBy('date')->first();
        return view('dashboard', compact(
            'facturesCount', 'devisCount', 'bcCount', 'blCount',
            'employesCount', 'encaissementTotal', 'decaissementTotal',
            'gazoilMonthly', 'monthlyRevenue', 'topClients', 'topProducts',
            'totalCheques', 'totalDebit', 'totalCredit', 'nextCheque'
        ));
    }

    /**
     * Generate and download a PDF report with all dashboard analytics and explanations.
     *
     * @return \Illuminate\Http\Response
     */
    public function report()
    {
        // Gather all analytics (same as index)
        $facturesCount = \App\Models\Facture::count();
        $devisCount = \App\Models\Devis::count();
        $bcCount = \App\Models\BonCommande::count();
        $blCount = \App\Models\BonLivraison::count();
        $employesCount = \App\Models\Employe::count();
        $encaissementTotal = \App\Models\EncaissementClient::sum('montant_debit') + \App\Models\Cheque::whereNotNull('montant_credite')->sum('montant_credite');
        $decaissementTotal = \App\Models\Cheque::whereNotNull('montant_debit')->sum('montant_debit') + \App\Models\OperationCaisse::where('type', 'décaissement')->sum('montant');
        $gazoilMonthly = \App\Models\Gazoil::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(montant) as total')
            ->whereNotNull('date')
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('year DESC, month DESC')
            ->take(12)
            ->get();
        $monthlyRevenue = \App\Models\Facture::selectRaw('YEAR(date) as year, MONTH(date) as month, SUM(total) as total')
            ->whereNotNull('date')
            ->groupByRaw('YEAR(date), MONTH(date)')
            ->orderByRaw('year DESC, month DESC')
            ->take(12)
            ->get();
        $topClients = \App\Models\Facture::selectRaw('nom_client, SUM(total) as total')
            ->groupBy('nom_client')->orderByDesc('total')->take(5)->get();
        $topProducts = \App\Models\FactureProduct::selectRaw('designation, SUM(quantite) as qty')
            ->groupBy('designation')->orderByDesc('qty')->take(5)->get();
        $totalCheques = \App\Models\Cheque::count();
        $totalDebit = \App\Models\Cheque::sum('montant_debit');
        $totalCredit = \App\Models\Cheque::sum('montant_credite');
        $nextCheque = \App\Models\Cheque::where('regle', 0)->orderBy('date')->first();
        // Generate PDF
        $pdf = \PDF::loadView('dashboard_report', compact(
            'facturesCount', 'devisCount', 'bcCount', 'blCount',
            'employesCount', 'encaissementTotal', 'decaissementTotal',
            'gazoilMonthly', 'monthlyRevenue', 'topClients', 'topProducts',
            'totalCheques', 'totalDebit', 'totalCredit', 'nextCheque'
        ));
        return $pdf->download('rapport-analytique-dashboard.pdf');
    }
}
