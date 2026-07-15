@extends('company.customer.layout')

@section('title', 'Customer Portal')
@section('heading', $customer->name)

@section('content')
<div class="container-xl">
    <div class="row g-3 mb-4">
        @foreach([
            ['Pending quotes', $stats['pending_quotes'], 'Review and approve dispatcher pricing'],
            ['Active shipments', $stats['active_shipments'], 'In dispatch or on the road'],
            ['Unpaid invoices', $stats['unpaid_invoices'], 'Awaiting settlement or confirmation'],
            ['Credit available', number_format($stats['credit_available']), 'Based on owner finance settings'],
        ] as $stat)
            <div class="col-md-3"><div class="card portal-stat"><div class="card-body"><div class="subheader">{{ $stat[0] }}</div><div class="h2 mb-2">{{ is_numeric($stat[1]) ? number_format($stat[1]) : $stat[1] }}</div><div class="text-secondary small">{{ $stat[2] }}</div></div></div></div>
        @endforeach
    </div>
    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center"><h3 class="card-title">Recent Shipments</h3>@if($customer->profile?->allow_self_booking)<a class="btn btn-primary" href="{{ route('customer.shipments.create') }}">New booking</a>@endif</div>
                <div class="table-responsive"><table class="table card-table"><thead><tr><th>Order</th><th>Route</th><th>Quote</th><th>Status</th><th></th></tr></thead><tbody>
                    @forelse($shipments as $shipment)
                        <tr><td>{{ $shipment->order_number }}</td><td>{{ $shipment->origin_location }} to {{ $shipment->destination_location }}</td><td><span class="badge bg-{{ $shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary') }}-lt">{{ $shipment->quote_status }}</span></td><td>{{ str_replace('_', ' ', $shipment->derived_status) }}</td><td><a href="{{ route('customer.shipments.show', $shipment) }}">Open</a></td></tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-secondary py-4">No shipments yet.</td></tr>
                    @endforelse
                </tbody></table></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card">
                <div class="card-header"><h3 class="card-title">Invoices</h3></div>
                <div class="list-group list-group-flush">
                    @forelse($invoices as $invoice)
                        <div class="list-group-item"><div class="fw-semibold">{{ $invoice->invoice_number }}</div><div class="text-secondary">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount) }} · {{ $invoice->status }}</div></div>
                    @empty
                        <div class="list-group-item text-secondary">No invoices available.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
