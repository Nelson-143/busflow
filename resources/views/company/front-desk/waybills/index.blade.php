@extends('layouts.tabler')

@section('title', 'Waybills')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Waybills</h2></div><div class="col-auto"><a href="{{ route('front-desk.waybills.create') }}" class="btn btn-primary">New waybill</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.front-desk.partials.flash')
    <form class="card mb-3"><div class="card-body row g-2"><div class="col-md"><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Tracking, barcode, phone, customer"></div><div class="col-md-3"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(['received','manifested','dispatched','in_transit','arrived','out_for_delivery','delivered','unclaimed','reminded','escalated','return_initiated','returned','abandoned','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div><div class="col-auto"><button class="btn">Search</button></div></div></form>
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table"><thead><tr><th>Tracking</th><th>Route</th><th>People</th><th>Payment</th><th>Status</th><th></th></tr></thead><tbody>
        @forelse($waybills as $waybill)
            <tr><td><div class="fw-semibold">{{ $waybill->tracking_number }}</div><div class="text-secondary">{{ $waybill->barcode }}</div></td><td>{{ $waybill->origin_location }}<br><span class="text-secondary">{{ $waybill->destination_location }}</span></td><td>{{ $waybill->shipper_name }}<br><span class="text-secondary">{{ $waybill->consignee_name }}</span></td><td>{{ $waybill->currency }} {{ number_format((float)$waybill->amount) }}<br><span class="text-secondary">{{ str_replace('_', ' ', $waybill->payment_method) }}</span></td><td><span class="badge bg-{{ $waybill->status_badge }}-lt">{{ str_replace('_', ' ', $waybill->status) }}</span></td><td><a class="btn btn-sm" href="{{ route('front-desk.waybills.show', $waybill) }}">Open</a></td></tr>
        @empty
            <tr><td colspan="6" class="text-center text-secondary py-4">No waybills found.</td></tr>
        @endforelse
    </tbody></table></div><div class="card-footer">{{ $waybills->links() }}</div></div>
</div></div>
@endsection
