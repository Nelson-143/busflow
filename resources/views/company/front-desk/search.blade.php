@extends('layouts.tabler')

@section('title', 'Customer Search')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Front desk</div><h2 class="page-title">Customer Service Search</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <form class="card mb-3"><div class="card-body row g-2"><div class="col"><input name="q" class="form-control form-control-lg" value="{{ request('q') }}" placeholder="Tracking number, barcode, phone, shipper or consignee"></div><div class="col-auto"><button class="btn btn-primary btn-lg">Search</button></div></div></form>
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table"><thead><tr><th>Tracking</th><th>Route</th><th>Customer</th><th>Status</th><th></th></tr></thead><tbody>@forelse($results as $waybill)<tr><td>{{ $waybill->tracking_number }}</td><td>{{ $waybill->origin_location }} to {{ $waybill->destination_location }}</td><td>{{ $waybill->shipper_name }}<br><span class="text-secondary">{{ $waybill->consignee_name }}</span></td><td><span class="badge bg-{{ $waybill->status_badge }}-lt">{{ str_replace('_', ' ', $waybill->status) }}</span></td><td><a href="{{ route('front-desk.waybills.show', $waybill) }}" class="btn btn-sm">Open</a></td></tr>@empty<tr><td colspan="5" class="text-center text-secondary py-4">Enter a search term to find a waybill.</td></tr>@endforelse</tbody></table></div></div>
</div></div>
@endsection
