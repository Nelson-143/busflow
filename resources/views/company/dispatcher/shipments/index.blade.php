@extends('layouts.tabler')

@section('title', 'Dispatcher Bookings')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Dispatcher</div>
                <h2 class="page-title">Bookings Queue</h2>
            </div>
            <div class="col-auto"><a href="{{ route('dispatcher.shipments.create') }}" class="btn btn-primary">New booking</a></div>
        </div>
    </div>
</div>
<div class="page-body">
    <div class="container-xl">
        @include('company.dispatcher.partials.flash')
        <form class="card mb-3">
            <div class="card-body row g-2">
                <div class="col-md"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Search order, customer, route"></div>
                <div class="col-md-3">
                    <select class="form-select" name="status">
                        <option value="">All statuses</option>
                        <option value="pending" @selected(request('status') === 'pending')>Awaiting assignment</option>
                        <option value="assigned" @selected(request('status') === 'assigned')>Assigned</option>
                    </select>
                </div>
                <div class="col-auto"><button class="btn">Filter</button></div>
            </div>
        </form>
        <div class="card">
            <div class="table-responsive">
                <table class="table table-vcenter card-table">
                    <thead><tr><th>Booking</th><th>Customer</th><th>Route</th><th>Cargo</th><th>Status</th><th class="w-1"></th></tr></thead>
                    <tbody>
                        @forelse($shipments as $shipment)
                            <tr>
                                <td><div class="fw-semibold">{{ $shipment->order_number }}</div><div class="text-secondary">{{ ucfirst($shipment->priority) }}</div></td>
                                <td>{{ $shipment->customer?->name }}</td>
                                <td>{{ $shipment->origin_location }}<br><span class="text-secondary">{{ $shipment->destination_location }}</span></td>
                                <td>{{ str_replace('_', ' ', $shipment->cargo_type) }}<br><span class="text-secondary">{{ $shipment->measurement_label }}</span></td>
                                <td><span class="badge bg-{{ $shipment->trips->isEmpty() ? 'warning' : 'success' }}-lt">{{ $shipment->trips->isEmpty() ? 'Awaiting assignment' : $shipment->derived_status }}</span></td>
                                <td><a class="btn btn-sm" href="{{ route('dispatcher.shipments.show', $shipment) }}">{{ $shipment->trips->isEmpty() ? 'Assign' : 'Open' }}</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="text-center text-secondary py-4">No bookings found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="card-footer">{{ $shipments->links() }}</div>
        </div>
    </div>
</div>
@endsection
