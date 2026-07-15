@extends('company.customer.layout')

@section('title', 'Shipments')
@section('heading', $customer->name)

@section('content')
<div class="container-xl">
    <div class="d-flex align-items-center justify-content-between mb-3"><div><div class="page-pretitle">Portal</div><h2 class="page-title">Shipments</h2></div>@if($customer->profile?->allow_self_booking)<a href="{{ route('customer.shipments.create') }}" class="btn btn-primary">New booking</a>@endif</div>
    <div class="card"><div class="table-responsive"><table class="table card-table"><thead><tr><th>Order</th><th>Route</th><th>Quote</th><th>Amount</th><th>Payment</th><th></th></tr></thead><tbody>
        @forelse($shipments as $shipment)
            <tr><td>{{ $shipment->order_number }}</td><td>{{ $shipment->origin_location }} to {{ $shipment->destination_location }}</td><td><span class="badge bg-{{ $shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary') }}-lt">{{ $shipment->quote_status }}</span></td><td>{{ $shipment->quoted_amount ? $shipment->currency.' '.number_format((float) $shipment->quoted_amount) : 'Awaiting quote' }}</td><td>{{ $shipment->payment_status }}</td><td><a href="{{ route('customer.shipments.show', $shipment) }}">Open</a></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">No shipment requests found.</td></tr>
        @endforelse
    </tbody></table></div></div>
    <div class="mt-3">{{ $shipments->links() }}</div>
</div>
@endsection
