@extends('company.driver.layout')

@section('title', 'My Trips')
@section('heading', 'My Trips')

@section('content')
<div class="card driver-hero mb-3">
    <div class="card-body">
        <div class="driver-pill mb-3">{{ $driver->tenant?->name ?? auth()->user()->tenant?->name ?? 'Transport Company' }}</div>
        <h1 class="h2 mb-1">Your assigned trips</h1>
        <div class="text-secondary">Open a trip to start inspection, send location, log expenses, or complete delivery.</div>
    </div>
</div>

<div class="row g-3">
    @forelse($trips as $trip)
        <div class="col-12">
            <a href="{{ route('driver.trips.show', $trip) }}" class="card driver-trip-card text-reset text-decoration-none">
                <div class="card-body">
                    <div class="d-flex justify-content-between gap-3 align-items-start">
                        <div>
                            <div class="subheader">{{ $trip->trip_number }}</div>
                            <h2 class="h3 mb-1">{{ $trip->origin_location }} to {{ $trip->destination_location }}</h2>
                            <div class="text-secondary">{{ $trip->vehicle?->registration_number ?? 'No vehicle' }} · {{ $trip->load_type_label }} · {{ $trip->consignments_count }} consignments</div>
                        </div>
                        <span class="badge bg-{{ $trip->status_badge }}-lt">{{ $trip->status_label }}</span>
                    </div>
                    <div class="row g-2 mt-3">
                        <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Departure</div><div class="fw-semibold">{{ $trip->planned_departure?->format('M d, H:i') ?? 'Not set' }}</div></div></div>
                        <div class="col-6"><div class="border rounded p-2"><div class="text-secondary small">Arrival</div><div class="fw-semibold">{{ $trip->planned_arrival?->format('M d, H:i') ?? 'Not set' }}</div></div></div>
                    </div>
                </div>
            </a>
        </div>
    @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center text-secondary py-5">No trips assigned yet.</div>
            </div>
        </div>
    @endforelse
</div>

<div class="mt-3">{{ $trips->links() }}</div>
@endsection
