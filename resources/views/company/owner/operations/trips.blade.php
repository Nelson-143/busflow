@extends('layouts.tabler')

@section('title', 'Owner Trips')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Trips</h2>
                <div class="text-secondary">Every trip is one truck, one driver, one route, with one or many consignments.</div>
            </div>
            <div class="col-auto ms-auto">
                <a href="{{ route('dispatcher.trips.reposition.create') }}" class="btn btn-primary">Move empty truck</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <form method="GET" class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md-3">
                    <input name="search" class="form-control" value="{{ request('search') }}" placeholder="Trip, route, truck, driver">
                </div>
                <div class="col-md-4">
                    <select name="status" class="form-select">
                        <option value="">All statuses</option>
                        @foreach($statusOptions as $status)
                            <option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="cargo_type" class="form-select">
                        <option value="">All cargo flows</option>
                        <option value="individual" @selected(request('cargo_type') === 'individual')>Individual only</option>
                        <option value="enterprise" @selected(request('cargo_type') === 'enterprise')>Enterprise only</option>
                        <option value="mixed" @selected(request('cargo_type') === 'mixed')>Mixed individual + enterprise</option>
                        <option value="reposition" @selected(request('cargo_type') === 'reposition')>Reposition trips</option>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
                @if(request()->hasAny(['search', 'status', 'cargo_type']))
                    <div class="col-auto"><a href="{{ route('owner.trips.index') }}" class="btn btn-ghost-secondary">Clear</a></div>
                @endif
            </div>
        </form>

        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Trip</th><th>Load</th><th>Route</th><th>Crew</th><th>Consignments</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                    @forelse($trips as $trip)
                        <tr>
                            <td><div class="fw-semibold">{{ $trip->trip_number }}</div><div class="text-secondary">{{ optional($trip->planned_departure)->format('M d, H:i') ?? 'Departure open' }}</div></td>
                            <td><span class="badge bg-{{ $trip->trip_type === 'reposition' ? 'orange' : 'primary' }}-lt">{{ $trip->trip_type === 'reposition' ? 'Empty move' : $trip->load_type_label }}</span><div class="text-secondary mt-1">{{ $trip->trip_type === 'reposition' ? 'Reposition trip' : ($trip->manifests->isNotEmpty() ? 'Manifest load' : 'Direct trip') }}</div></td>
                            <td>{{ $trip->origin_location }}<br><span class="text-secondary">{{ $trip->destination_location }}</span></td>
                            <td>{{ $trip->vehicle?->registration_number ?? 'No truck' }}<br><span class="text-secondary">{{ $trip->driver?->name ?? 'No driver' }}</span></td>
                            <td>
                                <div>{{ $trip->consignments_count }} total</div>
                                <div class="text-secondary">{{ $trip->enterprise_consignments_count }} enterprise · {{ $trip->individual_consignments_count }} individual</div>
                            </td>
                            <td><span class="badge bg-{{ $trip->status_badge }}-lt">{{ str_replace('_', ' ', $trip->status) }}</span></td>
                            <td class="text-end"><a href="{{ route('dispatcher.trips.show', $trip) }}" class="btn btn-sm btn-primary">Open details</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center text-secondary py-5">No trips found.</td></tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $trips->links() }}</div>
        </div>
    </div>
</div>
@endsection
