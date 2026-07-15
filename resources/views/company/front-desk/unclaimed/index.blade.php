@extends('layouts.tabler')

@section('title', 'Unclaimed Packages')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Front desk</div>
                <h2 class="page-title">Unclaimed Packages</h2>
                <div class="text-secondary mt-1">Track packages that arrived but have not been picked up, with storage fees optional by company policy.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.front-desk.partials.flash')
        @if(isset($errors) && $errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Unclaimed</div><div class="h1 mb-1">{{ $summary['unclaimed'] }}</div><div class="text-secondary">Waiting for pickup</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Return initiated</div><div class="h1 mb-1">{{ $summary['returning'] }}</div><div class="text-secondary">Moving back to sender</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Abandoned</div><div class="h1 mb-1">{{ $summary['abandoned'] }}</div><div class="text-secondary">Needs owner resolution</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Pending storage fees</div><div class="h1 mb-1">{{ number_format((float) $summary['pending_fees']) }}</div><div class="text-secondary">{{ $policy['storage_fees_enabled'] ? 'Enabled' : 'Fees disabled' }}</div></div></div></div>
        </div>

        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md"><input name="search" class="form-control" value="{{ request('search') }}" placeholder="Tracking, shipper, consignee or phone"></div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach(['arrived','unclaimed','reminded','escalated','return_initiated','returned','abandoned'] as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead>
                        <tr>
                            <th>Package</th>
                            <th>Parties</th>
                            <th>Age</th>
                            <th>Status</th>
                            <th>Fees</th>
                            <th style="min-width:360px">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse($waybills as $waybill)
                        <tr>
                            <td>
                                <a class="fw-semibold text-reset" href="{{ route('front-desk.waybills.show', $waybill) }}">{{ $waybill->tracking_number }}</a>
                                <div class="text-secondary">{{ $waybill->destination_location }}</div>
                                <div class="text-secondary">Arrived: {{ $waybill->arrived_at?->format('M d, Y') ?? 'Not recorded' }}</div>
                            </td>
                            <td>
                                <div>{{ $waybill->shipper_name }} <span class="text-secondary">{{ $waybill->shipper_phone }}</span></div>
                                <div>{{ $waybill->consignee_name }} <span class="text-secondary">{{ $waybill->consignee_phone }}</span></div>
                            </td>
                            <td>
                                <div class="h3 mb-0">{{ $waybill->unclaimed_age_days }}</div>
                                <div class="text-secondary">days</div>
                            </td>
                            <td><span class="badge bg-{{ $waybill->status_badge }}-lt">{{ ucwords(str_replace('_', ' ', $waybill->status)) }}</span></td>
                            <td>
                                <div>{{ $waybill->currency }} {{ number_format($waybill->pending_storage_fees) }}</div>
                                @if($waybill->storage_fee_waived)<span class="badge bg-success-lt">Waived</span>@endif
                            </td>
                            <td>
                                <div class="d-flex flex-wrap gap-2">
                                    @if(in_array($waybill->status, ['arrived','out_for_delivery','reminded','escalated']))
                                        <form method="POST" action="{{ route('front-desk.unclaimed.mark', $waybill) }}">@csrf<button class="btn btn-sm">Mark unclaimed</button></form>
                                    @endif
                                    <form method="POST" action="{{ route('front-desk.unclaimed.remind', $waybill) }}">@csrf<input type="hidden" name="recipient" value="consignee"><button class="btn btn-sm">Remind receiver</button></form>
                                    <form method="POST" action="{{ route('front-desk.unclaimed.remind', $waybill) }}">@csrf<input type="hidden" name="recipient" value="both"><button class="btn btn-sm">Remind both</button></form>
                                    <form method="POST" action="{{ route('front-desk.unclaimed.return', $waybill) }}">@csrf<button class="btn btn-sm btn-outline-warning">Return</button></form>
                                    <form method="POST" action="{{ route('front-desk.unclaimed.returned', $waybill) }}">@csrf<button class="btn btn-sm btn-outline-success">Returned</button></form>
                                </div>
                                <div class="row g-2 mt-2">
                                    <div class="col-7">
                                        <form method="POST" action="{{ route('front-desk.unclaimed.extend', $waybill) }}" class="d-flex gap-1">
                                            @csrf
                                            <input type="date" name="pickup_deadline_at" class="form-control form-control-sm" required>
                                            <button class="btn btn-sm">Extend</button>
                                        </form>
                                    </div>
                                    @if($policy['storage_fees_enabled'])
                                        <div class="col-5">
                                            <form method="POST" action="{{ route('front-desk.unclaimed.fees', $waybill) }}" class="d-flex gap-1">
                                                @csrf
                                                <input type="hidden" name="days_charged" value="{{ $waybill->unclaimed_age_days }}">
                                                <input type="number" step="0.01" name="amount" class="form-control form-control-sm" value="{{ $policy['storage_fee_amount'] }}">
                                                <button class="btn btn-sm">Fee</button>
                                            </form>
                                        </div>
                                    @endif
                                </div>
                                @if($waybill->pending_storage_fees > 0)
                                    <form method="POST" action="{{ route('front-desk.unclaimed.fees.waive', $waybill) }}" class="mt-2">@csrf<button class="btn btn-sm btn-outline-secondary">Waive pending fees</button></form>
                                @endif
                                @if(!in_array($waybill->status, ['delivered','returned','abandoned','cancelled']))
                                    <form method="POST" action="{{ route('front-desk.unclaimed.abandon', $waybill) }}" class="mt-2">
                                        @csrf
                                        <input type="hidden" name="resolution" value="written_off">
                                        <input type="hidden" name="notes" value="Marked abandoned after unclaimed package review.">
                                        <button class="btn btn-sm btn-outline-danger">Mark abandoned</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center text-secondary py-5">No unclaimed packages match this view.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $waybills->links() }}</div>
        </div>
    </div>
</div>
@endsection
