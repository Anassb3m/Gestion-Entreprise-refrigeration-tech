@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-primary text-white me-3">
                        <i class="bi bi-receipt fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Factures</div>
                        <div class="fs-3 fw-bold">{{ $facturesCount ?? '...' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-1s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-success text-white me-3">
                        <i class="bi bi-file-earmark-text fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Devis</div>
                        <div class="fs-3 fw-bold">{{ $devisCount ?? '...' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-2s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-warning text-dark me-3">
                        <i class="bi bi-bag-check fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Bons de Commande</div>
                        <div class="fs-3 fw-bold">{{ $bcCount ?? '...' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-3s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-info text-white me-3">
                        <i class="bi bi-truck fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Bons de Livraison</div>
                        <div class="fs-3 fw-bold">{{ $blCount ?? '...' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-4s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-secondary text-white me-3">
                        <i class="bi bi-people fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Employés</div>
                        <div class="fs-3 fw-bold">{{ $employesCount ?? '...' }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-5s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-dark text-white me-3">
                        <i class="bi bi-cash-coin fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Encaissement</div>
                        <div class="fs-3 fw-bold">{{ number_format($encaissementTotal ?? 0, 2, ',', ' ') }} DH</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-6s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-danger text-white me-3">
                        <i class="bi bi-credit-card-2-front fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Décaissement</div>
                        <div class="fs-3 fw-bold">{{ number_format($decaissementTotal ?? 0, 2, ',', ' ') }} DH</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 col-sm-6 col-lg-3">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-7s">
                <div class="card-body d-flex align-items-center">
                    <div class="icon-circle bg-light text-dark me-3">
                        <i class="bi bi-calendar-event fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Prochain chèque à régler</div>
                        @if($nextCheque)
                            <div class="fw-bold">{{ $nextCheque->numero }}</div>
                            <div class="small">{{ $nextCheque->date ? $nextCheque->date->format('d/m/Y') : '-' }}</div>
                            <div class="small">{{ $nextCheque->client->nom ?? '-' }}</div>
                            <div class="fw-bold">{{ number_format($nextCheque->montant_debit, 2) }} DH</div>
                        @else
                            <div class="text-muted">Aucun</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row g-4 mb-4">
        <div class="col-12 col-lg-6">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-8s">
                <div class="card-body">
                    <h6 class="card-title mb-3"><i class="bi bi-fuel-pump me-2"></i>Consommation mensuelle de gazoil (DH)</h6>
                    <canvas id="gazoilMonthlyChart" height="60"></canvas>
                </div>
            </div>
        </div>
        <div class="col-12 col-lg-6">
            <div class="card card-dashboard h-100 border-0 shadow animate__animated animate__fadeInDown animate__delay-9s">
                <div class="card-body">
                    <h6 class="card-title mb-3"><i class="bi bi-cash-stack me-2"></i>Statistiques Chèques</h6>
                    <ul class="list-unstyled mb-0">
                        <li><b>Nombre de chèques :</b> {{ $totalCheques }}</li>
                        <li><b>Total Débit :</b> {{ number_format($totalDebit, 2) }} DH</li>
                        <li><b>Total Crédité :</b> {{ number_format($totalCredit, 2) }} DH</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-lg-8 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0"><i class="bi bi-graph-up-arrow me-2"></i>Revenus Mensuels</h5>
                </div>
                <div class="card-body">
                    <canvas id="monthlyRevenueChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0"><i class="bi bi-pie-chart-fill me-2"></i>Répartition des Documents</h5>
                </div>
                <div class="card-body">
                    <canvas id="docDistributionChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0"><i class="bi bi-people-fill me-2"></i>Top Clients</h5>
                </div>
                <div class="card-body">
                    <canvas id="topClientsChart" height="120"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0"><i class="bi bi-box-seam me-2"></i>Top Produits</h5>
                </div>
                <div class="card-body">
                    <canvas id="topProductsChart" height="120"></canvas>
                </div>
            </div>
        </div>
    </div>
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pb-0 d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="bi bi-lightbulb me-2"></i>Informations & Astuces</h5>
                    <a href="{{ route('dashboard.report') }}" class="btn btn-outline-primary btn-sm"><i class="bi bi-download"></i> Télécharger le rapport analytique</a>
                </div>
                <div class="card-body">
                    <ul class="list-unstyled mb-0">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Générez des PDF pour chaque document en un clic.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Ajoutez dynamiquement des produits à vos documents.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Consultez les statistiques de vos ventes et clients.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Utilisez le menu Documents pour accéder rapidement à tous vos fichiers.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Le tableau de bord est responsive et optimisé pour tous les appareils.</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Téléchargez un rapport PDF détaillé de toutes les statistiques et explications.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
    // Data for charts from backend
    const gazoilMonthlyLabels = @json($gazoilMonthly->reverse()->map(fn($m) => sprintf('%02d/%d', $m->month, $m->year)));
    const gazoilMonthlyData = @json($gazoilMonthly->reverse()->map(fn($m) => $m->total));
    const monthlyRevenueLabels = @json($monthlyRevenue->reverse()->map(fn($m) => sprintf('%02d/%d', $m->month, $m->year)));
    const monthlyRevenueData = @json($monthlyRevenue->reverse()->map(fn($m) => $m->total));
    const topClientsLabels = @json($topClients->pluck('nom_client'));
    const topClientsData = @json($topClients->pluck('total'));
    const topProductsLabels = @json($topProducts->pluck('designation'));
    const topProductsData = @json($topProducts->pluck('qty'));

    // DEBUG: Log all chart data to console
    console.log('gazoilMonthlyLabels', gazoilMonthlyLabels);
    console.log('gazoilMonthlyData', gazoilMonthlyData);
    console.log('monthlyRevenueLabels', monthlyRevenueLabels);
    console.log('monthlyRevenueData', monthlyRevenueData);
    console.log('topClientsLabels', topClientsLabels);
    console.log('topClientsData', topClientsData);
    console.log('topProductsLabels', topProductsLabels);
    console.log('topProductsData', topProductsData);

    window.addEventListener('DOMContentLoaded', function() {
        // Only render charts if data is valid arrays
        if (Array.isArray(gazoilMonthlyLabels) && Array.isArray(gazoilMonthlyData) && gazoilMonthlyLabels.length && gazoilMonthlyData.length) {
            new Chart(document.getElementById('gazoilMonthlyChart'), {
                type: 'bar',
                data: {
                    labels: gazoilMonthlyLabels,
                    datasets: [{
                        label: 'Gazoil (DH)',
                        data: gazoilMonthlyData,
                        backgroundColor: 'rgba(13,110,253,0.7)'
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        if (Array.isArray(monthlyRevenueLabels) && Array.isArray(monthlyRevenueData) && monthlyRevenueLabels.length && monthlyRevenueData.length) {
            new Chart(document.getElementById('monthlyRevenueChart'), {
                type: 'line',
                data: {
                    labels: monthlyRevenueLabels,
                    datasets: [{
                        label: 'Revenus (DH)',
                        data: monthlyRevenueData,
                        backgroundColor: 'rgba(13,110,253,0.2)',
                        borderColor: 'rgba(13,110,253,1)',
                        borderWidth: 3,
                        tension: 0.4,
                        fill: true,
                        pointRadius: 5,
                        pointHoverRadius: 8
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    scales: { y: { beginAtZero: true } }
                }
            });
        }
        new Chart(document.getElementById('docDistributionChart'), {
            type: 'doughnut',
            data: {
                labels: ['Factures', 'Devis', 'Bons de Commande', 'Bons de Livraison'],
                datasets: [{
                    data: [{{ $facturesCount ?? 0 }}, {{ $devisCount ?? 0 }}, {{ $bcCount ?? 0 }}, {{ $blCount ?? 0 }}],
                    backgroundColor: [
                        'rgba(13,110,253,0.7)',
                        'rgba(25,135,84,0.7)',
                        'rgba(255,193,7,0.7)',
                        'rgba(13,202,240,0.7)'
                    ],
                    borderWidth: 2
                }]
            },
            options: { plugins: { legend: { position: 'bottom' } } }
        });
        if (Array.isArray(topClientsLabels) && Array.isArray(topClientsData) && topClientsLabels.length && topClientsData.length) {
            new Chart(document.getElementById('topClientsChart'), {
                type: 'bar',
                data: {
                    labels: topClientsLabels,
                    datasets: [{
                        label: 'Montant (DH)',
                        data: topClientsData,
                        backgroundColor: 'rgba(25,135,84,0.7)'
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    indexAxis: 'y',
                    scales: { x: { beginAtZero: true } }
                }
            });
        }
        if (Array.isArray(topProductsLabels) && Array.isArray(topProductsData) && topProductsLabels.length && topProductsData.length) {
            new Chart(document.getElementById('topProductsChart'), {
                type: 'bar',
                data: {
                    labels: topProductsLabels,
                    datasets: [{
                        label: 'Quantité vendue',
                        data: topProductsData,
                        backgroundColor: 'rgba(255,193,7,0.7)'
                    }]
                },
                options: {
                    plugins: { legend: { display: false } },
                    indexAxis: 'y',
                    scales: { x: { beginAtZero: true } }
                }
            });
        }
    });
</script>
@endsection
