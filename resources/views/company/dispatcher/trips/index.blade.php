@extends('layouts.tabler')

@section('title', 'Dispatcher Trips')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Trip Management</h2></div><div class="col-auto ms-auto"><a href="{{ route('dispatcher.trips.reposition.create') }}" class="btn btn-primary">Move empty truck</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.dispatcher.partials.flash')
    <form class="card mb-3"><div class="card-body row g-2"><div class="col-md-4"><select name="status" class="form-select"><option value="">All trip statuses</option>@foreach(['planned','in_transit','arrived','delivered','completed','incident','cancelled'] as $status)<option value="{{ $status }}" @selected(request('status') === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div><div class="col-auto"><button class="btn">Filter</button></div></div></form>
    <div class="card"><div class="table-responsive"><table class="table table-vcenter card-table">
        <thead><tr><th>Trip</th><th>Load</th><th>Route</th><th>Truck</th><th>Driver</th><th>Schedule</th><th>Status</th><th></th></tr></thead>
        <tbody>
            @forelse($trips as $trip)
                <tr>
                    <td><div class="fw-semibold">{{ $trip->trip_number }}</div><div class="text-secondary">{{ $trip->trip_type === 'reposition' ? 'Reposition trip' : ($trip->shipmentOrder?->order_number ?: 'Shared load') }}</div></td>
                    <td><span class="badge bg-{{ $trip->trip_type === 'reposition' ? 'orange' : 'primary' }}-lt">{{ $trip->trip_type === 'reposition' ? 'Empty move' : $trip->load_type_label }}</span><div class="text-secondary mt-1">{{ $trip->consignments_count }} consignments</div></td>
                    <td>{{ $trip->origin_location }}<br><span class="text-secondary">{{ $trip->destination_location }}</span></td>
                    <td>{{ $trip->vehicle?->registration_number }}<br><span class="text-secondary">{{ $trip->vehicle?->current_location ?: 'Location not set' }}</span></td>
                    <td>{{ $trip->driver?->name }}</td>
                    <td>{{ optional($trip->planned_departure)->format('M d, H:i') ?? 'Not set' }}<br><span class="text-secondary">{{ optional($trip->planned_arrival)->format('M d, H:i') ?? 'Arrival open' }}</span></td>
                    <td><span class="badge bg-{{ $trip->status_badge }}-lt">{{ $trip->status_label }}</span></td>
                    <td><a class="btn btn-sm" href="{{ route('dispatcher.trips.show', $trip) }}">Control</a></td>
                </tr>
            @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">No trips found.</td></tr>
            @endforelse
        </tbody>
    </table></div><div class="card-footer">{{ $trips->links() }}</div></div>
</div></div>
@endsection
