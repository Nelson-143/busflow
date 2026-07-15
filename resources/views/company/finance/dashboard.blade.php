@extends('layouts.tabler')

@section('title', 'Finance Dashboard')

@section('content')
<style>
    .section-eyebrow{
        text-transform:uppercase;
        font-size:.72rem;
        letter-spacing:.08em;
        font-weight:600;
        color:var(--tblr-secondary,#667085);
        margin-bottom:.5rem;
    }
    .profit-hero{
        background:linear-gradient(135deg, rgba(var(--tblr-primary-rgb,32,107,196),.04), transparent 60%);
    }
    .kpi-tile{padding:4px 0;}
    .kpi-tile + .kpi-tile{border-top:1px solid var(--tblr-border-color,#e6e7e9);padding-top:14px;margin-top:14px;}
    @media (min-width:768px){
        .kpi-tile{border-top:0 !important;padding:4px 18px;border-left:1px solid var(--tblr-border-color,#e6e7e9);margin-top:0 !important;}
        .kpi-tile:first-child{border-left:0;padding-left:0;}
    }
</style>

<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Finance</div>
                <h2 class="page-title">Financial Summary</h2>
                <div class="text-secondary mt-1">{{ now()->format('F Y') }} &middot; {{ $currency }}</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">

        {{-- Headline: net profit as the lead figure, everything else as supporting context --}}
        <div class="card profit-hero mb-3">
            <div class="card-body">
                <div class="row g-4 align-items-center">
                    <div class="col-md-4">
                        <div class="subheader">Net profit this month</div>
                        <div class="display-6 fw-bold mb-1 {{ $summary['profit'] >= 0 ? 'text-success' : 'text-danger' }}">{{ $currency }} {{ number_format($summary['profit']) }}</div>
                        <div class="text-secondary">{{ $summary['profit'] >= 0 ? 'Positive margin this month.' : 'Costs exceeded revenue this month.' }}</div>
                    </div>
                    <div class="col-md-8">
                        <div class="row">
                            <div class="col-6 col-lg-4 kpi-tile">
                                <div class="subheader">Revenue</div>
                                <div class="h2 mb-0">{{ number_format($summary['revenue']) }}</div>
                                <div class="text-secondary small">{{ $currency }}</div>
                            </div>
                            <div class="col-6 col-lg-4 kpi-tile">
                                <div class="subheader">Expenses</div>
                                <div class="h2 mb-0">{{ number_format($summary['expenses']) }}</div>
                                <div class="text-secondary small">{{ $currency }}</div>
                            </div>
                            <div class="col-6 col-lg-4 kpi-tile">
                                <div class="subheader">A/R outstanding</div>
                                <div class="h2 mb-0">{{ number_format($summary['outstanding']) }}</div>
                                <div class="text-secondary small {{ $summary['overdue'] > 0 ? 'text-danger' : '' }}">{{ number_format($summary['overdue']) }} overdue</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Headline visual --}}
        <div class="card mb-3">
            <div class="card-header"><h3 class="card-title">Revenue, expenses and profit trend</h3></div>
            <div class="card-body"><div style="height: 360px;"><canvas id="financeTrendChart"></canvas></div></div>
        </div>

        {{-- Breakdown --}}
        <div class="section-eyebrow">Breakdown</div>
        <div class="row row-cards mb-3">
            <div class="col-lg-3 col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Revenue mix</h3></div>
                    <div class="card-body"><div style="height: 260px;"><canvas id="revenueMixChart"></canvas></div></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Expense breakdown</h3></div>
                    <div class="card-body"><div style="height: 260px;"><canvas id="expenseBreakdownChart"></canvas></div></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Receivables aging</h3></div>
                    <div class="card-body"><div style="height: 260px;"><canvas id="agingChart"></canvas></div></div>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Fleet cost watch</h3></div>
                    <div class="card-body"><div style="height: 260px;"><canvas id="fleetCostChart"></canvas></div></div>
                </div>
            </div>
        </div>

        {{-- Needs attention --}}
        <div class="section-eyebrow">Needs your attention</div>
        <div class="row row-cards">
            <div class="col-lg-4">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Follow-up queue</h3></div>
                    <div class="list-group list-group-flush">
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Pending expenses</span>
                            <span class="badge bg-warning-lt fs-5">{{ number_format($summary['pending_expenses']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Unreconciled advances</span>
                            <span class="badge bg-blue-lt fs-5">{{ number_format($summary['unreconciled_advances']) }}</span>
                        </div>
                        <div class="list-group-item d-flex justify-content-between align-items-center">
                            <span>Overdue invoices</span>
                            <span class="badge bg-danger-lt fs-5">{{ number_format($summary['overdue']) }}</span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-8">
                <div class="card h-100">
                    <div class="card-header"><h3 class="card-title">Overdue invoices</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Invoice</th><th>Customer</th><th>Due date</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                                @forelse($overdueInvoices as $invoice)
                                    <tr><td>{{ $invoice->invoice_number }}</td><td>{{ $invoice->customer?->name }}</td><td>{{ $invoice->due_date->format('M d, Y') }}</td><td class="text-end">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount) }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No overdue invoices.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Pending expense review</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table">
                            <thead><tr><th>Driver</th><th>Trip</th><th>Category</th><th class="text-end">Amount</th></tr></thead>
                            <tbody>
                                @forelse($pendingExpenses as $expense)
                                    <tr><td>{{ $expense->driver?->name }}</td><td>{{ $expense->trip?->trip_number }}</td><td>{{ ucfirst($expense->category) }}</td><td class="text-end">{{ $expense->currency }} {{ number_format((float) $expense->amount) }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No pending expenses.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Driver advances to reconcile</h3></div>
                    <div class="table-responsive">
                        <table class="table card-table">
                            <thead><tr><th>Driver</th><th>Trip</th><th>Status</th><th class="text-end">Balance</th></tr></thead>
                            <tbody>
                                @forelse($advances as $advance)
                                    <tr><td>{{ $advance->driver?->name }}</td><td>{{ $advance->trip?->trip_number }}</td><td><span class="badge bg-{{ $advance->status_badge }}-lt">{{ str_replace('_', ' ', $advance->status) }}</span></td><td class="text-end">{{ $advance->currency }} {{ number_format($advance->remaining_balance) }}</td></tr>
                                @empty
                                    <tr><td colspan="4" class="text-center text-secondary py-4">No unreconciled advances.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-libraries')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endpush

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const charts = @json($charts);
    const palette = ['#2563eb', '#16a34a', '#dc2626', '#f59e0b', '#7c3aed', '#0891b2', '#64748b', '#ea580c'];
    const grid = { color: 'rgba(100, 116, 139, 0.16)' };

    new Chart(document.getElementById('financeTrendChart'), {
        type: 'line',
        data: {
            labels: charts.labels,
            datasets: [
                { label: 'B2B revenue', data: charts.b2bRevenue, borderColor: palette[0], backgroundColor: 'rgba(37,99,235,.12)', tension: .35, fill: true },
                { label: 'B2C collections', data: charts.b2cRevenue, borderColor: palette[1], backgroundColor: 'rgba(22,163,74,.10)', tension: .35, fill: true },
                { label: 'Expenses', data: charts.driverExpenses.map((v, i) => v + charts.maintenanceCosts[i]), borderColor: palette[2], backgroundColor: 'rgba(220,38,38,.08)', tension: .35, fill: true },
                { label: 'Net profit', data: charts.profit, borderColor: palette[3], borderDash: [6, 4], tension: .35 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid }, x: { grid: { display: false } } }, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('revenueMixChart'), {
        type: 'doughnut',
        data: { labels: ['B2B invoices', 'B2C collections'], datasets: [{ data: [charts.b2bRevenue.at(-1) || 0, charts.b2cRevenue.at(-1) || 0], backgroundColor: [palette[0], palette[1]], borderWidth: 0 }] },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('expenseBreakdownChart'), {
        type: 'bar',
        data: { labels: charts.expenseLabels.length ? charts.expenseLabels : ['No expenses'], datasets: [{ label: 'Amount', data: charts.expenseData.length ? charts.expenseData : [0], backgroundColor: palette }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('agingChart'), {
        type: 'bar',
        data: { labels: charts.agingLabels, datasets: [{ label: 'Outstanding', data: charts.agingData, backgroundColor: ['#16a34a', '#f59e0b', '#ea580c', '#dc2626'] }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid }, x: { grid: { display: false } } }, plugins: { legend: { display: false } } }
    });

    new Chart(document.getElementById('fleetCostChart'), {
        type: 'bar',
        data: { labels: charts.vehicleLabels.length ? charts.vehicleLabels : ['No vehicles'], datasets: [{ label: 'Maintenance cost', data: charts.vehicleCostData.length ? charts.vehicleCostData : [0], backgroundColor: palette[2] }, { label: 'Fuel liters', data: charts.vehicleFuelData.length ? charts.vehicleFuelData : [0], backgroundColor: palette[5] }] },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true, grid }, x: { stacked: true, grid: { display: false } } }, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
