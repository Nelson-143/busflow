@extends('layouts.tabler')

@section('title', 'Owner Tracking')

@section('content')
@php
    $locatedTrips = $activeTrips->filter(fn ($trip) => $trip->current_location_lat && $trip->current_location_lng)->values();
    $mapTrip = $locatedTrips->first();
@endphp
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Owner oversight</div>
                <h2 class="page-title">Assignment Board</h2>
                <div class="text-secondary">See what is moving, what is ready for dispatch, and what still needs assignment.</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        <div class="row row-cards">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Estimated Vehicle Location</h3>
                        <div class="card-actions text-secondary">Based on latest driver phone GPS update</div>
                    </div>
                    <div class="card-body">
                        @if($mapTrip)
                            <div class="row g-3">
                                <div class="col-lg-8">
                                    <div class="ratio ratio-21x9 rounded overflow-hidden border">
                                        <iframe
                                            src="https://www.openstreetmap.org/export/embed.html?bbox={{ (float) $mapTrip->current_location_lng - 0.03 }}%2C{{ (float) $mapTrip->current_location_lat - 0.03 }}%2C{{ (float) $mapTrip->current_location_lng + 0.03 }}%2C{{ (float) $mapTrip->current_location_lat + 0.03 }}&layer=mapnik&marker={{ $mapTrip->current_location_lat }}%2C{{ $mapTrip->current_location_lng }}"
                                            style="border:0"
                                            loading="lazy"
                                            title="Estimated vehicle location">
                                        </iframe>
                                    </div>
                                </div>
                                <div class="col-lg-4">
                                    <div class="subheader">Showing</div>
                                    <div class="h2 mb-1">{{ $mapTrip->vehicle?->registration_number ?? $mapTrip->trip_number }}</div>
                                    <div class="text-secondary">{{ $mapTrip->origin_location }} to {{ $mapTrip->destination_location }}</div>
                                    <div class="mt-3 text-secondary">Last update: {{ $mapTrip->last_gps_update_at?->diffForHumans() ?? 'not recorded' }}</div>
                                    <div class="text-secondary">Coordinates: {{ number_format((float) $mapTrip->current_location_lat, 6) }}, {{ number_format((float) $mapTrip->current_location_lng, 6) }}</div>
                                    <div class="btn-list mt-3">
                                        <a class="btn btn-primary" href="{{ route('dispatcher.trips.show', $mapTrip) }}">Open trip</a>
                                        <a class="btn" target="_blank" href="https://www.openstreetmap.org/?mlat={{ $mapTrip->current_location_lat }}&mlon={{ $mapTrip->current_location_lng }}#map=13/{{ $mapTrip->current_location_lat }}/{{ $mapTrip->current_location_lng }}">Open map</a>
                                    </div>
                                </div>
                            </div>
                        @else
                            <div class="text-secondary text-center py-4">No active trip has shared phone GPS yet.</div>
                        @endif
                    </div>
                    @if($locatedTrips->count() > 1)
                        <div class="list-group list-group-flush">
                            @foreach($locatedTrips->skip(1)->take(5) as $trip)
                                <a class="list-group-item list-group-item-action" href="{{ route('dispatcher.trips.show', $trip) }}">
                                    <div class="d-flex justify-content-between gap-3">
                                        <div><div class="fw-semibold">{{ $trip->vehicle?->registration_number ?? $trip->trip_number }}</div><div class="text-secondary">{{ $trip->origin_location }} to {{ $trip->destination_location }}</div></div>
                                        <div class="text-secondary">{{ $trip->last_gps_update_at?->diffForHumans() ?? 'No time' }}</div>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    @endif
                </div>
            </div>

            <div class="col-lg-7">
                <div class="card">
                    <div class="card-header"><h3 class="card-title">Active Trips</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Trip</th><th>Route</th><th>Crew</th><th>Load</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse($activeTrips as $trip)
                                <tr>
                                    <td><div class="fw-semibold">{{ $trip->trip_number }}</div><div class="text-secondary">{{ $trip->last_gps_update_at?->format('M d, H:i') ?? 'No GPS yet' }}</div></td>
                                    <td>{{ $trip->origin_location }}<br><span class="text-secondary">{{ $trip->destination_location }}</span></td>
                                    <td>{{ $trip->vehicle?->registration_number ?? 'No truck' }}<br><span class="text-secondary">{{ $trip->driver?->name ?? 'No driver' }}</span></td>
                                    <td>{{ $trip->load_type_label }}<div class="text-secondary">{{ $trip->consignments->count() }} consignments</div></td>
                                    <td><span class="badge bg-{{ $trip->status_badge }}-lt">{{ str_replace('_', ' ', $trip->status) }}</span>@if($trip->current_location_lat && $trip->current_location_lng)<div class="small text-secondary mt-1">GPS shared</div>@endif</td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-5">No active trips.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header"><h3 class="card-title">Manifests Waiting for Dispatch</h3></div>
                    <div class="table-responsive">
                        <table class="table table-vcenter card-table">
                            <thead><tr><th>Manifest</th><th>Route</th><th>Load</th><th>Status</th></tr></thead>
                            <tbody>
                            @forelse($pendingManifests as $manifest)
                                <tr>
                                    <td>{{ $manifest->manifest_number }}</td>
                                    <td>{{ $manifest->origin_location }}<br><span class="text-secondary">{{ $manifest->destination_location }}</span></td>
                                    <td>{{ $manifest->waybills_count }} individual<div class="text-secondary">{{ $manifest->shipment_orders_count }} enterprise</div></td>
                                    <td><span class="badge bg-{{ $manifest->status_badge }}-lt">{{ $manifest->status }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center text-secondary py-4">No manifests waiting.</td></tr>
                            @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card">
                    <div class="card-header">
                        <h3 class="card-title">Unassigned Enterprise Shipments</h3>
                        <div class="card-actions"><a href="{{ route('dispatcher.shipments.index', ['status' => 'pending']) }}">Assign</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($unassignedEnterprise as $shipment)
                            <div class="list-group-item">
                                <div class="fw-semibold">{{ $shipment->order_number }} · {{ $shipment->customer?->name }}</div>
                                <div class="text-secondary">{{ $shipment->origin_location }} to {{ $shipment->destination_location }}</div>
                                <div class="text-secondary">{{ number_format((float)$shipment->weight_kg, 2) }} kg · {{ $shipment->currency }} {{ number_format((float)($shipment->final_amount ?? $shipment->quoted_amount ?? 0)) }}</div>
                            </div>
                        @empty
                            <div class="list-group-item text-secondary">No enterprise shipments waiting.</div>
                        @endforelse
                    </div>
                </div>

                <div class="card mt-3">
                    <div class="card-header">
                        <h3 class="card-title">Individual Cargo Queue</h3>
                        <div class="card-actions"><a href="{{ route('front-desk.manifests.index') }}">Manifest</a></div>
                    </div>
                    <div class="list-group list-group-flush">
                        @forelse($readyWaybills as $waybill)
                            <div class="list-group-item">
                                <div class="d-flex justify-content-between gap-3">
                                    <div>
                                        <div class="fw-semibold">{{ $waybill->tracking_number }}</div>
                                        <div class="text-secondary">{{ $waybill->shipper_name }} to {{ $waybill->consignee_name }}</div>
                                    </div>
                                    <span class="badge bg-{{ $waybill->status_badge }}-lt align-self-start">{{ $waybill->status }}</span>
                                </div>
                            </div>
                        @empty
                            <div class="list-group-item text-secondary">No individual cargo waiting.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
