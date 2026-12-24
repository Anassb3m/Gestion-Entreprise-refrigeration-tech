<?php

namespace App\Http\Controllers;

use App\Models\Facture;
use App\Models\Gazoil;
use App\Services\ServiceOperationsDashboard;
use Carbon\CarbonImmutable;
use Illuminate\Support\Collection;

class HomeController extends Controller
{
    public function __construct(private ServiceOperationsDashboard $serviceDashboard)
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $serviceOverview = $this->serviceDashboard->forManager(auth()->user());
        // Main document counts
        $facturesCount = \App\Models\Facture::whereIn('stage', ['issued', 'credited'])->count();
        $devisCount = \App\Models\Devis::count();
        $bcCount = \App\Models\BonCommande::count();
        $blCount = \App\Models\BonLivraison::count();
        // Employés
        $employesCount = \App\Models\Employe::count();
        // Encaissement total
        $encaissementTotal = \App\Models\EncaissementClient::sum('montant_debit') + \App\Models\Cheque::whereNotNull('montant_credite')->sum('montant_credite');
        // Décaissement total
        $decaissementTotal = \App\Models\Cheque::whereNotNull('montant_debit')->sum('montant_debit') + \App\Models\OperationCaisse::whereIn('type', ['decaissement', 'décaissement'])->sum('montant');
        // Prochain chèque à encaisser
        $nextCheque = \App\Models\Cheque::where('regle', false)->whereNotNull('encaisse_le')->orderBy('encaisse_le')->first();
        // Consommation mensuelle de gazoil (12 derniers mois)
        $gazoilMonthly = $this->monthlyTotals(Gazoil::class, 'montant');
        // Revenus mensuels (Factures)
        $monthlyRevenue = $this->monthlyTotals(Facture::class, 'total');
        // Top clients (by total factures)
        $topClients = \App\Models\Facture::whereIn('stage', ['issued', 'credit', 'credited'])->selectRaw('nom_client, SUM(total) as total')
            ->groupBy('nom_client')->orderByDesc('total')->take(5)->get();
        // Top produits (by quantity sold)
        $topProducts = \App\Models\FactureProduct::whereHas('facture', fn ($q) => $q->where('stage', 'issued'))->selectRaw('designation, SUM(quantite) as qty')
            ->groupBy('designation')->orderByDesc('qty')->take(5)->get();
        // Cheque analytics (same as cheque index)
        $totalCheques = \App\Models\Cheque::count();
        $totalDebit = \App\Models\Cheque::sum('montant_debit');
        $totalCredit = \App\Models\Cheque::sum('montant_credite');
        $nextCheque = \App\Models\Cheque::where('regle', 0)->orderBy('date')->first();

        return view('dashboard', compact(
            'serviceOverview',
            'facturesCount', 'devisCount', 'bcCount', 'blCount',
            'employesCount', 'encaissementTotal', 'decaissementTotal',
            'gazoilMonthly', 'monthlyRevenue', 'topClients', 'topProducts',
            'totalCheques', 'totalDebit', 'totalCredit', 'nextCheque'
        ));
    }

    public function report()
    {
        // Gather all analytics (same as index)
        $facturesCount = \App\Models\Facture::whereIn('stage', ['issued', 'credited'])->count();
        $devisCount = \App\Models\Devis::count();
        $bcCount = \App\Models\BonCommande::count();
        $blCount = \App\Models\BonLivraison::count();
        $employesCount = \App\Models\Employe::count();
        $encaissementTotal = \App\Models\EncaissementClient::sum('montant_debit') + \App\Models\Cheque::whereNotNull('montant_credite')->sum('montant_credite');
        $decaissementTotal = \App\Models\Cheque::whereNotNull('montant_debit')->sum('montant_debit') + \App\Models\OperationCaisse::whereIn('type', ['decaissement', 'décaissement'])->sum('montant');
        $gazoilMonthly = $this->monthlyTotals(Gazoil::class, 'montant');
        $monthlyRevenue = $this->monthlyTotals(Facture::class, 'total');
        $topClients = \App\Models\Facture::whereIn('stage', ['issued', 'credit', 'credited'])->selectRaw('nom_client, SUM(total) as total')
            ->groupBy('nom_client')->orderByDesc('total')->take(5)->get();
        $topProducts = \App\Models\FactureProduct::whereHas('facture', fn ($q) => $q->where('stage', 'issued'))->selectRaw('designation, SUM(quantite) as qty')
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

    private function monthlyTotals(string $model, string $amountColumn): Collection
    {
        $end = CarbonImmutable::now()->endOfMonth();
        $start = $end->startOfMonth()->subMonths(11);
        $dailyTotals = $model::query()
            ->when($model === Facture::class, fn ($q) => $q->whereIn('stage', ['issued', 'credit', 'credited']))
            ->select('date')
            ->selectRaw("SUM({$amountColumn}) as total")
            ->whereNotNull('date')
            ->whereBetween('date', [$start->toDateString(), $end->toDateString()])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        return $dailyTotals
            ->groupBy(fn ($row): string => CarbonImmutable::parse($row->date)->format('Y-m'))
            ->map(function (Collection $rows, string $month): object {
                $date = CarbonImmutable::createFromFormat('Y-m', $month);

                return (object) [
                    'year' => (int) $date->format('Y'),
                    'month' => (int) $date->format('n'),
                    'total' => $rows->sum('total'),
                ];
            })
            ->values();
    }
}
