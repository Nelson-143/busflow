@extends('layouts.tabler')

@section('title', 'Consignment Pickups')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Consignment ePOD</div><h2 class="page-title">Consignment pickup queue</h2><div class="text-secondary">Final receiver signatures are captured here after branch arrival.</div></div><div class="col-auto"><span class="badge bg-success-lt">{{ $completedToday }} completed today</span></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.front-desk.partials.flash')
    <form class="card mb-3" method="GET">
        <div class="card-body"><div class="row g-2"><div class="col-md-10"><input name="search" value="{{ request('search') }}" class="form-control" placeholder="Search tracking, barcode, consignee or phone"></div><div class="col-md-2"><button class="btn btn-primary w-100">Search</button></div></div></div>
    </form>
    <div class="card">
        <div class="table-responsive">
            <table class="table table-vcenter card-table">
                <thead><tr><th>Tracking</th><th>Owner</th><th>Consignee</th><th>Load</th><th>Status</th><th></th></tr></thead>
                <tbody>
                @forelse($waybills as $waybill)
                    <tr>
                        <td><div class="fw-semibold">{{ $waybill->consignment?->consignment_number ?? $waybill->tracking_number }}</div><div class="text-secondary">{{ $waybill->destination_location }}</div></td>
                        <td>{{ $waybill->consignment?->owner_name ?? $waybill->shipper_name }}<div class="text-secondary">{{ $waybill->consignment?->owner_type_label ?? 'Individual' }}</div></td>
                        <td>{{ $waybill->consignee_name }}<div class="text-secondary">{{ $waybill->consignee_phone }}</div></td>
                        <td>{{ $waybill->pieces }} pcs · {{ number_format((float)$waybill->weight_kg, 2) }} kg</td>
                        <td><span class="badge bg-{{ $waybill->status_badge }}-lt">{{ ucwords(str_replace('_',' ', $waybill->status)) }}</span></td>
                        <td class="text-end"><a href="{{ route('front-desk.pickups.show', $waybill) }}" class="btn btn-primary">Process pickup</a></td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-center text-secondary py-5">No consignments are waiting for pickup.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="card-footer">{{ $waybills->links() }}</div>
    </div>
</div></div>
@endsection
