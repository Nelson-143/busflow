@extends('company.customer.layout')

@section('title', $shipment->order_number)
@section('heading', $customer->name)

@section('content')
<div class="container-xl">
    <div class="d-flex align-items-center justify-content-between mb-3"><div><div class="page-pretitle">Shipment</div><h2 class="page-title">{{ $shipment->order_number }}</h2><div class="text-secondary">{{ $shipment->origin_location }} to {{ $shipment->destination_location }}</div></div><a href="{{ route('customer.shipments.index') }}" class="btn">Back</a></div>
    <div class="row row-cards">
        <div class="col-lg-8">
            <div class="card mb-3"><div class="card-header"><h3 class="card-title">Quote and Movement</h3></div><div class="card-body">
                <div class="row g-3">
                    <div class="col-md-4"><div class="subheader">Quote status</div><span class="badge bg-{{ $shipment->quote_status === 'accepted' ? 'success' : ($shipment->quote_status === 'quoted' ? 'warning' : 'secondary') }}-lt">{{ $shipment->quote_status }}</span></div>
                    <div class="col-md-4"><div class="subheader">Amount</div><div class="h3">{{ $shipment->quoted_amount ? $shipment->currency.' '.number_format((float) $shipment->quoted_amount) : 'Awaiting quote' }}</div></div>
                    <div class="col-md-4"><div class="subheader">Shipment status</div>{{ str_replace('_', ' ', $shipment->derived_status) }}</div>
                </div>
                @if($shipment->quoted_amount)
                    <div class="table-responsive mt-3">
                        <table class="table table-sm">
                            <tbody>
                                <tr><td>Transportation rate</td><td class="text-end">{{ $shipment->currency }} {{ number_format((float) ($shipment->quote_breakdown['transport_rate'] ?? $shipment->quoted_amount), 2) }}</td></tr>
                                @foreach($shipment->quote_charge_lines as $charge)
                                    <tr><td>{{ $charge['label'] }}</td><td class="text-end">{{ $shipment->currency }} {{ number_format((float) $charge['amount'], 2) }}</td></tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
                @if(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount)
                    <form method="POST" action="{{ route('customer.shipments.accept-quote', $shipment) }}" class="mt-4">@csrf<button class="btn btn-primary">Accept quote</button></form>
                @endif
            </div></div>
            <div class="card"><div class="card-header"><h3 class="card-title">Trip Updates</h3></div><div class="list-group list-group-flush">
                @forelse($shipment->trips as $trip)
                    @php($tripRegion = in_array($trip->status, ['arrived', 'delivered', 'completed'], true) ? $trip->destination_location : ($trip->status === 'planned' ? $trip->origin_location : 'En route to '.$trip->destination_location))
                    <div class="list-group-item"><span class="step-dot me-2"></span><strong>{{ $trip->trip_number }}</strong> · {{ $trip->status_label }}<div class="text-secondary small">Region: {{ $tripRegion }}</div></div>
                @empty
                    <div class="list-group-item text-secondary">No trip assigned yet.</div>
                @endforelse
            </div></div>
        </div>
        <div class="col-lg-4">
            <div class="card mb-3"><div class="card-header"><h3 class="card-title">Documents</h3></div><div class="list-group list-group-flush">@forelse($documents as $document)<div class="list-group-item"><div class="fw-semibold">{{ $document->file_name }}</div><div class="text-secondary small">{{ $document->status }}</div></div>@empty<div class="list-group-item text-secondary">No uploaded documents.</div>@endforelse</div></div>
            <div class="card"><div class="card-header"><h3 class="card-title">Invoices</h3></div><div class="list-group list-group-flush">
                @forelse($shipment->invoices as $invoice)
                    <div class="list-group-item"><div class="fw-semibold">{{ $invoice->invoice_number }}</div><div class="text-secondary">{{ $invoice->currency }} {{ number_format((float) $invoice->total_amount) }} · {{ $invoice->status }}</div><a class="btn btn-sm mt-2" target="_blank" href="{{ route('finance.invoices.print', [$invoice, 'full']) }}">Open invoice</a>@if($invoice->status !== 'paid')<form method="POST" action="{{ route('customer.payments.store', $invoice) }}" class="mt-2">@csrf<div class="row g-2"><div class="col-6"><input type="number" step="0.01" min="1" name="amount" value="{{ $invoice->balance_due }}" class="form-control form-control-sm"></div><div class="col-6"><select name="method" class="form-select form-select-sm"><option value="bank_transfer">Bank</option><option value="mpesa">M-Pesa</option><option value="cash">Cash</option></select></div><div class="col-12"><input name="transaction_reference" class="form-control form-control-sm" placeholder="Reference"></div><div class="col-12"><button class="btn btn-sm w-100">Submit payment proof</button></div></div></form>@endif</div>
                @empty
                    <div class="list-group-item text-secondary">No invoice yet.</div>
                @endforelse
            </div></div>
        </div>
    </div>
</div>
@endsection
