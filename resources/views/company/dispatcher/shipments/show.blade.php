@extends('layouts.tabler')

@section('title', $shipment->order_number)

@section('content')
@php
    $creditOnHold = (bool) $shipment->customer?->is_credit_on_hold;
    $quoteBadge = $shipment->quote_status === 'accepted' ? 'success' : (in_array($shipment->quote_status, ['pending', 'quoted'], true) ? 'warning' : ($shipment->quote_status === 'rejected' ? 'danger' : 'secondary'));
    $quoteLabel = $shipment->quote_status === 'pending' && $shipment->quoted_amount ? 'pending acceptance' : str_replace('_', ' ', $shipment->quote_status ?? 'pending');
@endphp
<style>
    .glance-item{padding:6px 18px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .glance-item:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .glance-item{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:10px 0 0;}
        .glance-item:first-child{border-top:0;}
    }
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Booking</div><div class="d-flex align-items-center gap-2"><h2 class="page-title mb-0">{{ $shipment->order_number }}</h2><span class="badge bg-{{ $quoteBadge }}-lt">{{ $quoteLabel }}</span></div><div class="text-secondary">{{ $shipment->customer?->name }} &middot; {{ $shipment->origin_location }} to {{ $shipment->destination_location }}</div></div></div></div></div>

<div class="page-body"><div class="container-xl">
    @include('company.dispatcher.partials.flash')

    @if($creditOnHold)
        <div class="alert alert-danger d-flex align-items-center justify-content-between mb-3">
            <div><strong>Customer credit is on hold.</strong> Resolve this with finance before assigning a truck.</div>
        </div>
    @endif

    {{-- Booking at a glance --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Goods</div>
                    <div class="fw-semibold">{{ ucfirst($shipment->cargo_type) }}</div>
                    <div class="text-secondary small">{{ $shipment->cargo_description ?: 'No description' }}</div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Measure</div>
                    <div class="fw-semibold">{{ $shipment->measurement_label }}</div>
                    @if($shipment->weight_kg)<div class="text-secondary small">{{ number_format((float) $shipment->weight_kg, 2) }} kg equiv.</div>@endif
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Requested pickup</div>
                    <div class="fw-semibold">{{ optional($shipment->requested_pickup_date)->format('M d, Y') ?? 'Not set' }}</div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Price offer</div>
                    <div>
                        <span class="badge bg-{{ $quoteBadge }}-lt">{{ $quoteLabel }}</span>
                        @if($shipment->quoted_amount)<div class="fw-semibold mt-1">{{ $shipment->currency }} {{ number_format((float) $shipment->quoted_amount) }}</div>@endif
                    </div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Customer credit</div>
                    <span class="badge bg-{{ $creditOnHold ? 'danger' : 'success' }}-lt">{{ $creditOnHold ? 'On hold' : 'Clear for dispatch' }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Trips for this booking</h3>
                    <div class="card-actions"><span class="badge bg-secondary-lt">{{ $shipment->trips->count() }}</span></div>
                </div>
                <div class="table-responsive">
                    <table class="table card-table">
                        <thead><tr><th>Trip</th><th>Truck</th><th>Driver</th><th>Status</th><th></th></tr></thead>
                        <tbody>
                            @forelse($shipment->trips as $trip)
                                <tr><td>{{ $trip->trip_number }}</td><td>{{ $trip->vehicle?->registration_number }}</td><td>{{ $trip->driver?->name }}</td><td><span class="badge bg-{{ $trip->status_badge }}-lt">{{ str_replace('_', ' ', $trip->status) }}</span></td><td><a href="{{ route('dispatcher.trips.show', $trip) }}">Control</a></td></tr>
                            @empty
                                <tr><td colspan="5" class="text-secondary text-center py-4">No trip assigned yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <form method="POST" action="{{ route('dispatcher.shipments.assign-trip', $shipment) }}" class="card">
                @csrf
                <div class="card-header"><h3 class="card-title">Assign truck and driver</h3></div>
                <div class="card-body">
                    @if($creditOnHold)
                        <div class="alert alert-danger">Customer credit is on hold. Resolve before dispatching this booking.</div>
                    @elseif($shipment->quoted_amount && $shipment->quote_status !== 'accepted')
                        <div class="alert alert-warning">This booking is priced and pending acceptance. Mark it accepted to create the invoice before assigning the trip.</div>
                    @endif
                    <div class="mb-3"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select" required><option value="">Select available truck in {{ $shipment->origin_location }}</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} &middot; {{ $vehicle->make }} {{ $vehicle->model }} &middot; {{ $vehicle->current_location ?: $shipment->origin_location }} &middot; {{ number_format((float) $vehicle->current_odometer_km) }} km</option>@endforeach</select><div class="form-hint">Only vehicles currently at the trip origin are shown. Create a reposition trip when the truck is elsewhere.</div></div>
                    <div class="mb-3"><label class="form-label">Driver</label><select name="driver_id" class="form-select" required><option value="">Select ready driver</option>@foreach($drivers as $driver)<option value="{{ $driver->id }}">{{ $driver->name }} &middot; {{ $driver->license_class }} &middot; rating {{ $driver->rating }}</option>@endforeach</select></div>
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label">Pickup time</label><input type="datetime-local" name="planned_departure" class="form-control" required></div>
                        <div class="col-md-6"><label class="form-label">Expected delivery time</label><input type="datetime-local" name="planned_arrival" class="form-control"></div>
                    </div>
                    <div class="row g-2 mt-1">
                        <div class="col-md-6"><label class="form-label">Journey type</label><select name="trip_type" class="form-select"><option value="primary">Main journey</option><option value="transshipment">Move to another truck</option><option value="last_mile">Final delivery</option><option value="reposition">Reposition / empty move</option><option value="return_empty">Return without load</option></select></div>
                        <div class="col-md-6">
                            <label class="form-label">Planned route distance (km)</label>
                            <input type="number" step="0.01" name="route_distance_km" class="form-control" value="{{ old('route_distance_km', $plannedRouteDistance) }}">
                            <div class="form-hint">Comes from company routes when available. Driver odometer records actual km at trip end.</div>
                        </div>
                    </div>
                    <div class="mt-3"><label class="form-label">Assignment notes</label><textarea name="notes" rows="3" class="form-control"></textarea></div>
                </div>
                <div class="card-footer text-end"><button class="btn btn-primary">Assign trip</button></div>
            </form>
        </div>

        <div class="col-lg-5">
            <form method="POST" action="{{ route('dispatcher.shipments.quote', $shipment) }}" class="card mb-3">
                @csrf
                <div class="card-header"><h3 class="card-title">Price for customer</h3></div>
                <div class="card-body">
                    <div class="subheader mb-2">Base pricing</div>
                    <div class="row g-2">
                        <div class="col-md-6"><label class="form-label required">Transportation rate</label><input type="number" step="0.01" min="0" name="transport_rate" id="transport_rate" value="{{ old('transport_rate', $shipment->quote_breakdown['transport_rate'] ?? $shipment->quoted_amount) }}" class="form-control quote-money" required></div>
                        <div class="col-md-6"><label class="form-label">Valid until</label><input type="date" name="quote_expires_at" value="{{ old('quote_expires_at', optional($shipment->quote_expires_at)->format('Y-m-d')) }}" class="form-control"></div>
                    </div>
                    <input type="hidden" name="quoted_amount" id="quoted_amount" value="{{ old('quoted_amount', $shipment->quoted_amount ?: 0) }}">

                    <hr class="my-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="subheader mb-0">Other charges</span>
                        <button type="button" class="btn btn-sm" id="add-quote-charge">Add charge</button>
                    </div>
                    <div id="quote-charges" class="vstack gap-2">
                        @php($chargeRows = old('charges', $shipment->quote_charge_lines ?: [['label' => '', 'amount' => '']]))
                        @foreach($chargeRows as $index => $charge)
                            <div class="row g-2 quote-charge-row">
                                <div class="col-7"><input name="charges[{{ $index }}][label]" class="form-control" placeholder="Handling, storage, insurance..." value="{{ $charge['label'] ?? '' }}"></div>
                                <div class="col-4"><input type="number" step="0.01" min="0" name="charges[{{ $index }}][amount]" class="form-control quote-money" placeholder="0.00" value="{{ $charge['amount'] ?? '' }}"></div>
                                <div class="col-1"><button type="button" class="btn btn-icon quote-charge-remove" aria-label="Remove">x</button></div>
                            </div>
                        @endforeach
                    </div>

                    <hr class="my-3">
                    <div class="subheader mb-2">Tax</div>
                    <div class="row g-2">
                        <div class="col-md-6">
                            <label class="form-label">Tax rate</label>
                            <div class="input-group">
                                <input type="number" step="0.01" min="0" max="100" name="tax_rate" id="quote-tax-rate" value="{{ old('tax_rate', $shipment->quote_breakdown['tax_rate'] ?? $defaultTaxRate ?? 0) }}" class="form-control quote-tax">
                                <span class="input-group-text">%</span>
                            </div>
                            <div class="form-hint">Default comes from Company Settings. You can override it for this booking.</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Tax amount</label>
                            <div class="form-control-plaintext fw-bold">{{ $shipment->currency }} <span id="quote-tax-amount">{{ number_format((float) ($shipment->quote_breakdown['tax_amount'] ?? 0), 2) }}</span></div>
                        </div>
                    </div>

                    <hr class="my-3">
                    <div class="subheader mb-2">Notes</div>
                    <textarea name="quote_notes" rows="3" class="form-control">{{ old('quote_notes', $shipment->quote_notes) }}</textarea>

                    <div class="alert alert-info mt-3 mb-0">
                        <div class="d-flex justify-content-between"><span>Subtotal</span><strong>{{ $shipment->currency }} <span id="quote-subtotal">{{ number_format((float) ($shipment->quote_breakdown['subtotal'] ?? $shipment->quoted_amount), 2) }}</span></strong></div>
                        <div class="d-flex justify-content-between mt-1"><span>Total customer price</span><strong>{{ $shipment->currency }} <span id="quote-total">{{ number_format((float) $shipment->quoted_amount, 2) }}</span></strong></div>
                    </div>
                </div>
                <div class="card-footer d-flex flex-wrap justify-content-between gap-2">
                    <div class="btn-list">
                        @if($shipment->quoted_amount)
                            <a class="btn" target="_blank" href="{{ route('dispatcher.shipments.quote.print', [$shipment, 'quotation']) }}">Print quotation</a>
                            <a class="btn" target="_blank" href="{{ route('dispatcher.shipments.quote.print', [$shipment, 'proforma']) }}">Print proforma</a>
                        @endif
                        @if($shipment->invoices->isNotEmpty())
                            <a class="btn" href="{{ route('finance.invoices.show', $shipment->invoices->first()) }}">Open invoice</a>
                        @endif
                    </div>
                    <div class="btn-list">
                        @if(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount)
                            <button type="submit" form="accept-quote-form" class="btn btn-success">Mark accepted and invoice</button>
                            <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#declineQuoteModal">Decline</button>
                        @endif
                        <button class="btn btn-outline-primary">Save pricing</button>
                    </div>
                </div>
            </form>
            @if(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount)
                <form id="accept-quote-form" method="POST" action="{{ route('dispatcher.shipments.accept-quote', $shipment) }}" class="d-none">@csrf</form>
                <div class="modal modal-blur fade" id="declineQuoteModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered">
                        <form method="POST" action="{{ route('dispatcher.shipments.decline-quote', $shipment) }}" class="modal-content">
                            @csrf
                            <div class="modal-header"><h5 class="modal-title">Decline booking</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                            <div class="modal-body">
                                <label class="form-label">Reason</label>
                                <textarea name="reason" rows="3" class="form-control" placeholder="Customer declined, price expired, duplicate booking..."></textarea>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn" data-bs-dismiss="modal">Cancel</button><button class="btn btn-danger">Mark declined</button></div>
                        </form>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div></div>
@endsection

@push('page-scripts')
<template id="quote-charge-template">
    <div class="row g-2 quote-charge-row">
        <div class="col-7"><input data-field="label" class="form-control" placeholder="Handling, storage, insurance..."></div>
        <div class="col-4"><input data-field="amount" type="number" step="0.01" min="0" class="form-control quote-money" placeholder="0.00"></div>
        <div class="col-1"><button type="button" class="btn btn-icon quote-charge-remove" aria-label="Remove">x</button></div>
    </div>
</template>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const chargeList = document.getElementById('quote-charges');
    const addButton = document.getElementById('add-quote-charge');
    const template = document.getElementById('quote-charge-template');
    const totalInput = document.getElementById('quoted_amount');
    const subtotalText = document.getElementById('quote-subtotal');
    const taxInput = document.getElementById('quote-tax-rate');
    const taxAmountText = document.getElementById('quote-tax-amount');
    const totalText = document.getElementById('quote-total');

    const refreshNames = () => {
        chargeList?.querySelectorAll('.quote-charge-row').forEach((row, index) => {
            row.querySelector('[data-field="label"], input[name$="[label]"]')?.setAttribute('name', `charges[${index}][label]`);
            row.querySelector('[data-field="amount"], input[name$="[amount]"]')?.setAttribute('name', `charges[${index}][amount]`);
        });
    };

    const moneyValue = (input) => Number.parseFloat(input?.value || '0') || 0;
    const refreshTotal = () => {
        let subtotal = 0;
        document.querySelectorAll('.quote-money').forEach(input => subtotal += moneyValue(input));
        const taxRate = moneyValue(taxInput);
        const tax = subtotal * (taxRate / 100);
        const total = subtotal + tax;
        totalInput.value = total.toFixed(2);
        subtotalText.textContent = subtotal.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        taxAmountText.textContent = tax.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        totalText.textContent = total.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
    };

    addButton?.addEventListener('click', () => {
        const clone = template.content.firstElementChild.cloneNode(true);
        chargeList.appendChild(clone);
        refreshNames();
        refreshTotal();
    });

    chargeList?.addEventListener('click', event => {
        if (!event.target.closest('.quote-charge-remove')) {
            return;
        }
        event.target.closest('.quote-charge-row')?.remove();
        refreshNames();
        refreshTotal();
    });

    document.addEventListener('input', event => {
        if (event.target.classList.contains('quote-money') || event.target.classList.contains('quote-tax')) {
            refreshTotal();
        }
    });

    refreshNames();
    refreshTotal();
});
</script>
@endpush
