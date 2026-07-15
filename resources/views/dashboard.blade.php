@extends('layouts.tabler')

@section('title', 'Company Dashboard')

@php
    $currency = $tenant->settings['currency'] ?? 'TZS';
    $setupDone = collect($setup)->filter()->count();
    $setupTotal = count($setup);
@endphp

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Company Owner</div>
                <h2 class="page-title">{{ $tenant->name }}</h2>
                <div class="text-secondary mt-1">
                    {{ now()->format('l, F j, Y') }} · {{ ucfirst($tenant->subscription_plan) }} plan · {{ $currency }}
                </div>
            </div>
            <div class="col-auto ms-auto d-print-none">
                <div class="btn-list">
                    <a href="{{ route('owner.tracking.index') }}" class="btn btn-primary">
                        Tracking Board
                    </a>
                    <a href="{{ route('owner.finance.index') }}" class="btn">
                        Finance
                    </a>
                    <a href="{{ route('owner.team.index') }}" class="btn">
                        Team
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="card tf-hero-card mb-3">
            <div class="card-body">
                <div class="row g-3 align-items-center">
                    <div class="col-lg">
                        <div class="subheader">TruckFlow</div>
                        <h2 class="mb-1">Company command center for cargo, fleet, and money.</h2>
                        <div class="text-secondary">Use this page to understand the company health at a glance. The actual daily workflow sits in the Operations menu: receive cargo, create manifests, assign truck and driver, track delivery, and release pickup.</div>
                    </div>
                    <div class="col-lg-auto">
                        <div class="row g-2 text-center">
                            <div class="col-4">
                                <div class="border rounded p-2 bg-white">
                                    <div class="h2 mb-0">{{ $stats['ready_individual_waybills'] + $stats['pending_enterprise_shipments'] }}</div>
                                    <div class="text-secondary small">waiting</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2 bg-white">
                                    <div class="h2 mb-0">{{ $stats['dispatchable_manifests'] }}</div>
                                    <div class="text-secondary small">to assign</div>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="border rounded p-2 bg-white">
                                    <div class="h2 mb-0">{{ $stats['active_trips'] }}</div>
                                    <div class="text-secondary small">moving</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row row-deck row-cards">
            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.vehicles.index') }}" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Fleet</div><div class="h1 mb-1">{{ $stats['vehicles'] }}</div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M5 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M15 17a2 2 0 1 0 4 0a2 2 0 0 0 -4 0"/><path d="M5 17h-2v-6l2 -5h9l4 5h3v6h-2"/><path d="M9 17h6"/></svg></span>
                        </div>
                        <div class="text-secondary">{{ $stats['available_vehicles'] }} available</div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.drivers.index') }}" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Drivers</div><div class="h1 mb-1">{{ $stats['drivers'] }}</div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M8 7a4 4 0 1 0 8 0a4 4 0 0 0 -8 0"/><path d="M6 21v-2a4 4 0 0 1 4 -4h4a4 4 0 0 1 4 4v2"/></svg></span>
                        </div>
                        <div class="text-secondary">{{ $stats['active_drivers'] }} active</div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.trips.index') }}" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Active Trips</div><div class="h1 mb-1">{{ $stats['active_trips'] }}</div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M4 19h16"/><path d="M7 16v-8"/><path d="M12 16v-12"/><path d="M17 16v-5"/></svg></span>
                        </div>
                        <div class="text-secondary">Trips moving now</div>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-lg-3">
                <a href="{{ route('owner.finance.index') }}" class="card tf-stat-card tf-action-card">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start">
                            <div><div class="subheader">Monthly Profit</div><div class="h1 mb-1">{{ number_format($financialSummary['profit']) }}</div></div>
                            <span class="tf-icon-box"><svg xmlns="http://www.w3.org/2000/svg" class="icon" width="24" height="24" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round"><path stroke="none" d="M0 0h24v24H0z" fill="none"/><path d="M17 8v-3a1 1 0 0 0 -1 -1h-10a2 2 0 0 0 0 4h12a1 1 0 0 1 1 1v3"/><path d="M19 12v5a1 1 0 0 1 -1 1h-12a2 2 0 0 1 -2 -2v-10"/><path d="M16 14h.01"/></svg></span>
                        </div>
                        <div class="text-secondary">{{ $currency }} net this month</div>
                    </div>
                </a>
            </div>



            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Assignment Queues</h3>
                        <div class="card-actions"><a href="{{ route('owner.tracking.index') }}">Open board</a></div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6 col-lg-3">
                                <a href="{{ route('owner.shipments.index') }}" class="tf-muted-panel d-block p-3 text-reset text-decoration-none h-100">
                                    <div class="subheader">Enterprise shipments</div>
                                    <div class="h2 mb-1">{{ $stats['pending_enterprise_shipments'] }}</div>
                                    <div class="text-secondary">Unassigned FTL or mixed LTL candidates</div>
                                </a>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <a href="{{ route('owner.shipments.index') }}" class="tf-muted-panel d-block p-3 text-reset text-decoration-none h-100">
                                    <div class="subheader">Individual waybills</div>
                                    <div class="h2 mb-1">{{ $stats['ready_individual_waybills'] }}</div>
                                    <div class="text-secondary">Ready for manifest grouping</div>
                                </a>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <a href="{{ route('owner.tracking.index') }}" class="tf-muted-panel d-block p-3 text-reset text-decoration-none h-100">
                                    <div class="subheader">Closed manifests</div>
                                    <div class="h2 mb-1">{{ $stats['dispatchable_manifests'] }}</div>
                                    <div class="text-secondary">Waiting for dispatcher to assign</div>
                                </a>
                            </div>
                            <div class="col-sm-6 col-lg-3">
                                <a href="{{ route('owner.trips.index') }}" class="tf-muted-panel d-block p-3 text-reset text-decoration-none h-100">
                                    <div class="subheader">Active consignments</div>
                                    <div class="h2 mb-1">{{ $stats['active_consignments'] }}</div>
                                    <div class="text-secondary">Enterprise and individual cargo in progress</div>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>



            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Financial Trend</h3>
                        <div class="card-actions">
                            <a href="{{ route('owner.finance.index') }}">Open finance</a>
                        </div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <div class="text-secondary">Revenue</div>
                                    <div class="h3 mb-0">{{ number_format($financialSummary['revenue']) }}</div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <div class="text-secondary">Expenses</div>
                                    <div class="h3 mb-0">{{ number_format($financialSummary['expenses']) }}</div>
                                </div>
                            </div>
                            <div class="col-sm-4">
                                <div class="border rounded p-3">
                                    <div class="text-secondary">Profit</div>
                                    <div class="h3 mb-0">{{ number_format($financialSummary['profit']) }}</div>
                                </div>
                            </div>
                        </div>
                        <div style="height: 300px;"><canvas id="ownerFinanceChart"></canvas></div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Fleet Status</h3>
                    </div>
                    <div class="card-body">
                        <div style="height: 300px;"><canvas id="ownerFleetChart"></canvas></div>
                        <div class="mt-3 text-secondary">Overdue receivables: {{ $currency }} {{ number_format($financialSummary['overdue']) }}</div>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Truck Revenue This Month</h3>
                        <div class="card-actions"><a href="{{ route('owner.vehicles.index') }}">Open fleet</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Truck</th>
                                    <th>Status</th>
                                    <th class="text-end">Trips</th>
                                    <th class="text-end">Active</th>
                                    <th class="text-end">Distance</th>
                                    <th class="text-end">Revenue</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($vehiclePerformance as $item)
                                    <tr>
                                        <td>
                                            <div class="fw-semibold">{{ $item['vehicle']->registration_number }}</div>
                                            <div class="text-secondary">{{ Str::headline($item['vehicle']->type ?? 'Vehicle') }}</div>
                                        </td>
                                        <td><span class="badge bg-{{ $item['vehicle']->status_badge }}-lt">{{ Str::headline($item['vehicle']->status) }}</span></td>
                                        <td class="text-end">{{ $item['trips'] }}</td>
                                        <td class="text-end">{{ $item['active_trips'] }}</td>
                                        <td class="text-end">{{ number_format($item['distance'], 1) }} km</td>
                                        <td class="text-end fw-semibold">{{ $currency }} {{ number_format($item['revenue']) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-secondary text-center py-4">No truck revenue recorded this month.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
               <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Monthly Route Lanes</h3>
                        <div class="card-actions text-secondary">Waybill movement by direction</div>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            @forelse($routeLanes as $lane)
                                <div class="col-sm-6 col-lg">
                                    <div class="tf-muted-panel p-3 h-100">
                                        <div class="subheader">{{ $lane['lane'] }}</div>
                                        <div class="h2 mb-1">{{ $lane['waybills'] }}</div>
                                        <div class="text-secondary">{{ $currency }} {{ number_format($lane['revenue']) }} revenue</div>
                                        <div class="text-secondary">{{ number_format($lane['weight'], 2) }} kg moved</div>
                                    </div>
                                </div>
                            @empty
                                <div class="col-12 text-secondary text-center py-4">No waybill lane movement recorded this month.</div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Workspace Setup</h3>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-secondary">Progress</span>
                                <span class="text-secondary">{{ $setupDone }}/{{ $setupTotal }}</span>
                            </div>
                            <div class="progress">
                                <div class="progress-bar" style="width: {{ ($setupDone / max($setupTotal, 1)) * 100 }}%"></div>
                            </div>
                        </div>

                        @foreach ($setup as $label => $done)
                            <div class="d-flex align-items-center py-2 border-bottom">
                                <span class="badge me-2 {{ $done ? 'bg-success' : 'bg-secondary' }}"></span>
                                <span>{{ Str::headline($label) }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Today at a Glance</h3>
                    </div>
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-secondary mb-1">Cargo Records</div>
                                    <div class="h2 mb-1">{{ $stats['shipments'] }}</div>
                                    <div class="text-secondary">Waybills and full-truck bookings</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-secondary mb-1">Team Members</div>
                                    <div class="h2 mb-1">{{ $stats['team_members'] }}</div>
                                    <div class="text-secondary">Active users across company roles</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-secondary mb-1">Fleet Availability</div>
                                    <div class="h2 mb-1">{{ $stats['available_vehicles'] }}/{{ max($stats['vehicles'], 1) }}</div>
                                    <div class="text-secondary">Vehicles ready for assignment</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="border rounded p-3 h-100">
                                    <div class="text-secondary mb-1">Operations Attention</div>
                                    <div class="h2 mb-1">{{ $stats['border_trips'] + $stats['open_invoices'] }}</div>
                                    <div class="text-secondary">Trips or payments needing review</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Shipments</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Order</th>
                                    <th>Customer</th>
                                    <th>Destination</th>
                                    <th class="text-end">Amount</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentShipments as $shipment)
                                    <tr>
                                        <td>{{ $shipment->order_number }}</td>
                                        <td>{{ $shipment->customer->name ?? 'Unassigned' }}</td>
                                        <td>{{ Str::limit($shipment->destination_location, 28) }}</td>
                                        <td class="text-end">{{ $shipment->currency }} {{ number_format((float) ($shipment->final_amount ?? $shipment->quoted_amount ?? 0), 2) }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-secondary text-center py-4">No shipments yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Recent Trips</h3>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead>
                                <tr>
                                    <th>Trip</th>
                                    <th>Vehicle</th>
                                    <th>Driver</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($recentTrips as $trip)
                                    <tr>
                                        <td>{{ $trip->trip_number }}</td>
                                        <td>{{ $trip->vehicle->registration_number ?? 'Unassigned' }}</td>
                                        <td>{{ $trip->driver->name ?? 'Unassigned' }}</td>
                                        <td><span class="badge bg-{{ $trip->status_badge }}">{{ Str::headline($trip->status) }}</span></td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-secondary text-center py-4">No trips yet.</td>
                                    </tr>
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
    const financialCharts = @json($financialCharts);
    const colors = ['#2563eb', '#16a34a', '#dc2626', '#f59e0b'];

    new Chart(document.getElementById('ownerFinanceChart'), {
        type: 'line',
        data: {
            labels: financialCharts.labels,
            datasets: [
                { label: 'Enterprise revenue', data: financialCharts.b2bRevenue, borderColor: colors[0], backgroundColor: 'rgba(37,99,235,.10)', fill: true, tension: .35 },
                { label: 'Walk-in collections', data: financialCharts.b2cRevenue, borderColor: colors[1], backgroundColor: 'rgba(22,163,74,.10)', fill: true, tension: .35 },
                { label: 'Expenses', data: financialCharts.expenses, borderColor: colors[2], backgroundColor: 'rgba(220,38,38,.08)', fill: true, tension: .35 }
            ]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true }, x: { grid: { display: false } } }, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('ownerFleetChart'), {
        type: 'doughnut',
        data: {
            labels: financialCharts.fleetStatusLabels,
            datasets: [{ data: financialCharts.fleetStatusData, backgroundColor: ['#16a34a', '#f59e0b', '#dc2626', '#64748b'], borderWidth: 0 }]
        },
        options: { responsive: true, maintainAspectRatio: false, cutout: '68%', plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
