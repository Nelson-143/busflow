@extends('layouts.tabler')

@section('title', 'Live Tracking')

@section('content')
<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Dispatcher</div><h2 class="page-title">Live Tracking Board</h2></div></div></div></div>
<div class="page-body"><div class="container-xl">
    <div class="row row-cards">
        <div class="col-lg-8"><div class="card"><div class="card-header"><h3 class="card-title">Fleet Positions</h3></div><div class="card-body">
            <div class="border rounded p-4 bg-muted-lt" style="min-height: 360px;">
                @forelse($trips as $trip)
                    <div class="mb-3 p-3 bg-white rounded border">
                        <div class="d-flex justify-content-between"><div><div class="fw-semibold">{{ $trip->vehicle?->registration_number }} · {{ $trip->trip_number }}</div><div class="text-secondary">{{ $trip->origin_location }} to {{ $trip->destination_location }}</div></div><span class="badge bg-{{ $trip->status_badge }}-lt">{{ str_replace('_', ' ', $trip->status) }}</span></div>
                        <div class="progress mt-2"><div class="progress-bar" style="width: {{ $trip->progress_percent }}%"></div></div>
                        <div class="text-secondary mt-2">Driver: {{ $trip->driver?->name }} · Last update: {{ optional($trip->last_gps_update_at)->diffForHumans() ?? 'No GPS update yet' }}</div>
                    </div>
                @empty
                    <div class="text-center text-secondary py-5">No active vehicles to track.</div>
                @endforelse
            </div>
        </div></div></div>
        <div class="col-lg-4"><div class="card"><div class="card-header"><h3 class="card-title">Exceptions</h3></div><div class="list-group list-group-flush">@forelse($delayed as $trip)<a href="{{ route('dispatcher.trips.show', $trip) }}" class="list-group-item list-group-item-action"><div class="fw-semibold">{{ $trip->trip_number }} is delayed</div><div class="text-secondary">{{ $trip->vehicle?->registration_number }} · {{ $trip->driver?->name }}</div></a>@empty<div class="list-group-item text-secondary">No delayed trips.</div>@endforelse</div></div></div>
    </div>
</div></div>
@endsection
