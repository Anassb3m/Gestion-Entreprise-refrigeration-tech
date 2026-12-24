<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Rapport Analytique - Dashboard</title>
    <style>
        @page { margin: 32px 32px 32px 32px; }
        body { font-family: 'DejaVu Sans', Arial, sans-serif; font-size: 13px; color: #222; background: #f8f9fa; }
        h1, h2, h3 { color: #0d6efd; margin-bottom: 0.3em; }
        h1 { font-size: 2.1em; letter-spacing: 1px; border-bottom: 2px solid #0d6efd; padding-bottom: 8px; margin-bottom: 18px; }
        h2 { font-size: 1.3em; margin-top: 1.5em; }
        .section { margin-bottom: 28px; background: #fff; border-radius: 12px; box-shadow: 0 2px 12px #0d6efd22; padding: 18px 22px; }
        .kpi-table { width: 100%; border-collapse: collapse; margin-bottom: 0; }
        .kpi-table td {
            padding: 10px 14px;
            border-radius: 8px;
            font-size: 1.1em;
            font-weight: 600;
            color: #111 !important;
            text-align: center;
        }
        .kpi-facture { background: linear-gradient(90deg, #0d6efd 60%, #38b6ff 100%); }
        .kpi-devis { background: linear-gradient(90deg, #198754 60%, #43e97b 100%); }
        .kpi-bc { background: linear-gradient(90deg, #ffc107 60%, #ffe082 100%); }
        .kpi-bl { background: linear-gradient(90deg, #0dcaf0 60%, #6fe7f7 100%); }
        .kpi-emp { background: linear-gradient(90deg, #6f42c1 60%, #b39ddb 100%); }
        .kpi-enc { background: linear-gradient(90deg, #fd7e14 60%, #ffb380 100%); }
        .kpi-dec { background: linear-gradient(90deg, #dc3545 60%, #ffb3b3 100%); }
        .desc { color: #555; font-size: 0.97em; margin-bottom: 12px; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        th, td { border: 1px solid #e3e6f0; padding: 7px 12px; }
        th { background: #e3f0ff; color: #0d6efd; font-weight: 600; }
        tr:nth-child(even) td { background: #f8f9fa; }
        .chart-title { font-size: 1.1em; margin-top: 18px; color: #333; }
        .explanation { background: #e3f0ff; border-left: 4px solid #0d6efd; padding: 10px 16px; border-radius: 8px; margin-bottom: 18px; }
        ul { margin: 0 0 0 18px; }
        .footer { text-align: center; color: #888; font-size: 0.95em; margin-top: 32px; }
    </style>
</head>
<body>
    <h1>Rapport Analytique - Dashboard</h1>
    <div class="explanation">
        <b>Ce rapport présente une synthèse visuelle et analytique de votre activité.</b><br>
        Il met en avant les indicateurs clés, les tendances, et les clients/produits majeurs pour une prise de décision rapide et efficace.
    </div>
    <div class="section">
        <h2>Indicateurs Clés</h2>
        <table class="kpi-table">
            <tr>
                <td class="kpi-facture">🧾<br>Factures<br><span style="font-size:1.3em;">{{ $facturesCount }}</span></td>
                <td class="kpi-devis">📄<br>Devis<br><span style="font-size:1.3em;">{{ $devisCount }}</span></td>
                <td class="kpi-bc">🛒<br>Bons de Commande<br><span style="font-size:1.3em;">{{ $bcCount }}</span></td>
                <td class="kpi-bl">🚚<br>Bons de Livraison<br><span style="font-size:1.3em;">{{ $blCount }}</span></td>
            </tr>
            <tr>
                <td class="kpi-emp">👥<br>Employés<br><span style="font-size:1.3em;">{{ $employesCount }}</span></td>
                <td class="kpi-enc">💰<br>Encaissement<br><span style="font-size:1.3em;">{{ number_format($encaissementTotal, 2, ',', ' ') }} DH</span></td>
                <td class="kpi-dec">💸<br>Décaissement<br><span style="font-size:1.3em;">{{ number_format($decaissementTotal, 2, ',', ' ') }} DH</span></td>
                <td></td>
            </tr>
        </table>
        <div class="desc">Vue synthétique de l'activité financière et opérationnelle de l'entreprise.</div>
    </div>
    <div class="section">
        <h2>Chèques</h2>
        <table class="kpi-table">
            <tr>
                <td class="kpi-facture">Nombre<br><span style="font-size:1.1em;">{{ $totalCheques }}</span></td>
                <td class="kpi-dec">Débit<br><span style="font-size:1.1em;">{{ number_format($totalDebit, 2) }} DH</span></td>
                <td class="kpi-enc">Crédité<br><span style="font-size:1.1em;">{{ number_format($totalCredit, 2) }} DH</span></td>
                <td class="kpi-bl">Prochain à régler<br><span style="font-size:1.1em;">
                    @if($nextCheque)
                        N° {{ $nextCheque->numero }}<br>{{ $nextCheque->date ? $nextCheque->date->format('d/m/Y') : '-' }}<br>{{ $nextCheque->client->nom ?? '-' }}<br>{{ number_format($nextCheque->montant_debit, 2) }} DH
                    @else
                        Aucun
                    @endif
                </span></td>
            </tr>
        </table>
        <div class="desc">Suivi des chèques pour anticiper les flux de trésorerie et éviter les incidents de paiement.</div>
    </div>
    <div class="section">
        <h2>Consommation Mensuelle de Gazoil</h2>
        <table>
            <thead><tr><th>Mois</th><th>Montant (DH)</th></tr></thead>
            <tbody>
            @foreach($gazoilMonthly->reverse() as $m)
                <tr><td>{{ sprintf('%02d/%d', $m->month, $m->year) }}</td><td>{{ number_format($m->total, 2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div class="desc">Indicateur clé pour le suivi des coûts de déplacement et d'exploitation.</div>
    </div>
    <div class="section">
        <h2>Revenus Mensuels</h2>
        <table>
            <thead><tr><th>Mois</th><th>Revenus (DH)</th></tr></thead>
            <tbody>
            @foreach($monthlyRevenue->reverse() as $m)
                <tr><td>{{ sprintf('%02d/%d', $m->month, $m->year) }}</td><td>{{ number_format($m->total, 2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div class="desc">L'évolution des revenus mensuels permet d'identifier les tendances et les périodes de forte activité.</div>
    </div>
    <div class="section">
        <h2>Top Clients</h2>
        <table>
            <thead><tr><th>Client</th><th>Montant Total (DH)</th></tr></thead>
            <tbody>
            @foreach($topClients as $c)
                <tr><td>{{ $c->nom_client }}</td><td>{{ number_format($c->total, 2) }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div class="desc">Les clients les plus importants contribuent significativement au chiffre d'affaires.</div>
    </div>
    <div class="section">
        <h2>Top Produits</h2>
        <table>
            <thead><tr><th>Produit</th><th>Quantité Vendue</th></tr></thead>
            <tbody>
            @foreach($topProducts as $p)
                <tr><td>{{ $p->designation }}</td><td>{{ $p->qty }}</td></tr>
            @endforeach
            </tbody>
        </table>
        <div class="desc">Les produits les plus vendus sont à surveiller pour la gestion des stocks et des approvisionnements.</div>
    </div>
    <div class="section">
        <h2>Explications & Conseils</h2>
        <ul>
            <li>Ce rapport synthétise les principaux indicateurs de gestion et de performance de votre activité.</li>
            <li>Utilisez ces données pour piloter votre entreprise, anticiper les besoins de trésorerie et optimiser vos ressources.</li>
            <li>Pour plus de détails, consultez les modules spécifiques dans l'application.</li>
        </ul>
    </div>
    <div class="footer">
        Rapport généré le {{ now()->format('d/m/Y H:i') }} &mdash; {{ auth()->user()->organization->name }}
    </div>
</body>
</html>
