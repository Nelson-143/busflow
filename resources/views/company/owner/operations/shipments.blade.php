@extends('layouts.tabler')

@section('title', 'Owner Shipments')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Shipment Assignment</h2>
                <div class="text-secondary">Enterprise shipments can move as FTL or join an LTL manifest. Individual waybills wait for manifest dispatch.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards mb-3">
            @foreach([
                ['label' => 'Pending enterprise', 'value' => $stats['pending_enterprise'], 'hint' => 'Need trip or manifest'],
                ['label' => 'Ready individual', 'value' => $stats['ready_individual'], 'hint' => 'Waiting for manifest'],
                ['label' => 'Manifested individual', 'value' => $stats['manifested_individual'], 'hint' => 'Grouped for dispatch'],
                ['label' => 'Active consignments', 'value' => $stats['active_consignments'], 'hint' => 'Not yet delivered'],
            ] as $stat)
                <div class="col-sm-6 col-lg-3">
                    <div class="card tf-stat-card">
                        <div class="card-body">
                            <div class="subheader">{{ $stat['label'] }}</div>
                            <div class="h1 mb-1">{{ $stat['value'] }}</div>
                            <div class="text-secondary">{{ $stat['hint'] }}</div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <form method="GET" class="card mb-3">
            <div class="card-body">
                <div class="row g-2">
                    <div class="col-md-10"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search order, tracking, customer, shipper, destination"></div>
                    <div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div>
                </div>
            </div>
        </form>

        <div class="row row-cards">
            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Enterprise Shipments</h3>
                        <div class="card-actions"><a href="{{ route('dispatcher.shipments.index') }}">Dispatcher queue</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Order</th><th>Customer</th><th>Route</th><th>Assignment</th></tr></thead>
                            <tbody>
                            @forelse($enterpriseShipments as $shipment)
                                <tr>
                                    <td><div class="fw-semibold">{{ $shipment->order_number }}</div><div class="text-secondary">{{ $shipment->measurement_label }}</div></td>
                                    <td>{{ $shipment->customer?->name ?? 'Customer missing' }}</td>
                                    <td>{{ $shipment->origin_location }}<br><span class="text-secondary">{{ $shipment->destination_location }}</span></td>
                                    <td>
                                        @if($shipment->trips->isNotEmpty())
                                            <span class="badge bg-success-lt">FTL trip</span>
                                        @elseif($shipment->manifests->isNotEmpty())
                                            <span class="badge bg-primary-lt">LTL manifest</span>
                                        @else
                                            <span class="badge bg-warning-lt">Unassigned</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-4">No enterprise shipments found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">{{ $enterpriseShipments->links() }}</div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Individual Waybills</h3>
                        <div class="card-actions"><a href="{{ route('front-desk.waybills.index') }}">Front desk queue</a></div>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Tracking</th><th>Shipper</th><th>Receiver</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse($individualWaybills as $waybill)
                                <tr>
                                    <td><div class="fw-semibold">{{ $waybill->tracking_number }}</div><div class="text-secondary">{{ number_format((float)$waybill->weight_kg, 2) }} kg</div></td>
                                    <td>{{ $waybill->shipper_name }}<br><span class="text-secondary">{{ $waybill->shipper_phone }}</span></td>
                                    <td>{{ $waybill->consignee_name }}<br><span class="text-secondary">{{ $waybill->destination_location }}</span></td>
                                    <td><span class="badge bg-{{ $waybill->status_badge }}-lt">{{ str_replace('_', ' ', $waybill->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-4">No individual waybills found.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="card-footer">{{ $individualWaybills->links() }}</div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
