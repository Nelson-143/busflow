@extends('layouts.tabler')

@section('title', 'Create Invoice')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Finance</div><h2 class="page-title">Create B2B Invoice</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">@include('company.finance.partials.flash')
    <form method="POST" action="{{ route('finance.invoices.store') }}" class="card">@csrf
        <div class="card-body"><div class="row g-3">
            <div class="col-md-12"><label class="form-label required">Shipment order</label><select name="shipment_order_id" class="form-select" required><option value="">Select accepted or delivered shipment</option>@foreach($shipments as $shipment)<option value="{{ $shipment->id }}" data-amount="{{ $shipment->final_amount ?: $shipment->quoted_amount }}" @selected(old('shipment_order_id', $selectedShipmentId ?? null) === $shipment->id)>{{ $shipment->order_number }} · {{ $shipment->customer?->name }} · {{ $shipment->origin_location }} to {{ $shipment->destination_location }} · {{ $shipment->currency }} {{ number_format((float) ($shipment->final_amount ?: $shipment->quoted_amount)) }}</option>@endforeach</select></div>
            <div class="col-md-4"><label class="form-label required">Issue date</label><input type="date" name="issue_date" class="form-control" value="{{ now()->toDateString() }}" required></div>
            <div class="col-md-4"><label class="form-label required">Due date</label><input type="date" name="due_date" class="form-control" value="{{ now()->addDays(14)->toDateString() }}" required></div>
            <div class="col-md-4"><label class="form-label">Subtotal</label><input type="number" step="0.01" name="subtotal" class="form-control" placeholder="Defaults from accepted quote"></div>
            <div class="col-md-4"><label class="form-label">Tax amount</label><input type="number" step="0.01" name="tax_amount" class="form-control" value="0"></div>
        </div></div>
        <div class="card-footer text-end"><button class="btn btn-primary">Create invoice</button></div>
    </form>
</div></div>
@endsection
@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const shipment = document.querySelector('[name="shipment_order_id"]');
    const subtotal = document.querySelector('[name="subtotal"]');
    if (!shipment || !subtotal) return;
    function syncSubtotal() {
        const amount = shipment.selectedOptions[0]?.dataset.amount;
        if (amount && !subtotal.value) subtotal.value = amount;
    }
    shipment.addEventListener('change', syncSubtotal);
    syncSubtotal();
});
</script>
@endpush
