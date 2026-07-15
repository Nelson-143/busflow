@extends('layouts.tabler')

@section('title', $trip->trip_number)

@section('content')
@php
    $latestLat = $trip->current_location_lat ?: $trip->gpsLogs->first()?->lat;
    $latestLng = $trip->current_location_lng ?: $trip->gpsLogs->first()?->lng;
    $hasMapLocation = filled($latestLat) && filled($latestLng);
    $mapUrl = $hasMapLocation
        ? 'https://www.openstreetmap.org/export/embed.html?bbox='.
            ((float) $latestLng - 0.05).','.
            ((float) $latestLat - 0.05).','.
            ((float) $latestLng + 0.05).','.
            ((float) $latestLat + 0.05).
            '&layer=mapnik&marker='.$latestLat.','.$latestLng
        : null;
    $openSos = $trip->sosAlerts->firstWhere('status', 'open');
    $progressPercent = min(100, max(0, (float) $trip->progress_percent));
    $isClosedTrip = in_array($trip->status, ['completed', 'cancelled'], true);
@endphp
<style>
    .glance-item{padding:6px 16px;border-left:1px solid var(--tblr-border-color,#e6e7e9);}
    .glance-item:first-child{border-left:0;padding-left:0;}
    @media (max-width:767px){
        .glance-item{border-left:0;border-top:1px solid var(--tblr-border-color,#e6e7e9);padding:10px 0 0;}
        .glance-item:first-child{border-top:0;}
    }
    .sos-banner{border-left:4px solid var(--tblr-danger,#d63939);}
</style>

<div class="page-header d-print-none"><div class="container-xl"><div class="row g-2 align-items-center"><div class="col"><div class="page-pretitle">Trip control</div><h2 class="page-title">{{ $trip->trip_number }}</h2><div class="text-secondary">{{ $trip->route_stops_label }}</div></div><div class="col-auto"><a href="{{ route('dispatcher.trips.index') }}" class="btn">All trips</a></div></div></div></div>
<div class="page-body"><div class="container-xl">
    @include('company.dispatcher.partials.flash')

    @if($openSos)
        <div class="alert alert-danger sos-banner d-flex align-items-center justify-content-between mb-3" role="alert">
            <div><strong>SOS alert active</strong> &middot; {{ $openSos->message }} &middot; {{ $openSos->created_at->diffForHumans() }}</div>
            <a href="#sos-alerts" class="btn btn-sm btn-danger">Review</a>
        </div>
    @endif

    {{-- Trip at a glance: every key fact in one scan, no duplicates further down --}}
    <div class="card mb-3">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Status</div>
                    <span class="badge bg-{{ $trip->status_badge }}-lt">{{ $trip->status_label }}</span>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Truck</div>
                    <div class="fw-semibold">{{ $trip->vehicle?->registration_number ?? 'No truck' }}</div>
                    <div class="text-secondary small">{{ trim(($trip->vehicle?->make ?? '').' '.($trip->vehicle?->model ?? '')) ?: 'Vehicle details pending' }}</div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Driver</div>
                    <div class="fw-semibold">{{ $trip->driver?->name ?? 'No driver' }}</div>
                    <div class="text-secondary small">{{ $trip->driver?->phone ?? 'Phone not set' }}</div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Schedule</div>
                    <div class="fw-semibold">{{ optional($trip->planned_departure)->format('M d, H:i') ?? 'Open' }}</div>
                    <div class="text-secondary small">Arrive {{ optional($trip->planned_arrival)->format('M d, H:i') ?? 'not set' }}</div>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Load type</div>
                    <span class="badge bg-primary-lt">{{ $trip->load_type_label }}</span>
                </div>
                <div class="col-6 col-md-3 col-lg glance-item">
                    <div class="subheader">Consignments</div>
                    <div class="h3 mb-0">{{ $trip->consignments->count() }}</div>
                </div>


            </div>
        </div>
    </div>

    <div class="row row-cards">
        <div class="col-lg-7">
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Live vehicle location</h3>
                    <div class="card-actions text-secondary small">
                        {{ $trip->last_gps_update_at ? 'Updated '.$trip->last_gps_update_at->diffForHumans() : 'Waiting for driver phone location' }}
                    </div>
                </div>
                @if($hasMapLocation)
                    <div class="ratio ratio-21x9">
                        <iframe src="{{ $mapUrl }}" style="border:0" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
                    </div>
                    <div class="card-body border-top">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Latest position</div><a href="https://www.openstreetmap.org/?mlat={{ $latestLat }}&mlon={{ $latestLng }}#map=12/{{ $latestLat }}/{{ $latestLng }}" target="_blank" rel="noopener">Open map</a></div>
                            <div class="col-md-4"><div class="subheader">Driver</div>{{ $trip->driver?->name ?? 'Not assigned' }}</div>
                            <div class="col-md-4"><div class="subheader">Vehicle</div>{{ $trip->vehicle?->registration_number ?? 'No truck' }}</div>
                        </div>
                    </div>
                @else
                    <div class="card-body text-center py-5">
                        <div class="h3">No phone location yet</div>
                        <div class="text-secondary">The map will appear after the driver starts the trip or sends a location update.</div>
                    </div>
                @endif
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Route stops</h3>
                    <div class="card-actions"><span class="badge bg-blue-lt">{{ $trip->stops->count() }} stops</span></div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($trip->stops as $stop)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">Stop {{ $stop->stop_order }} · {{ $stop->location }}</div>
                                    <div class="text-secondary">{{ $stop->type_label }} · {{ $stop->planned_arrival_at?->format('M d, H:i') ?? 'Schedule open' }}</div>
                                </div>
                                <span class="badge bg-{{ $stop->status_badge }}-lt align-self-start">{{ ucwords($stop->status) }}</span>
                            </div>
                            @if($stop->dropoffConsignments->isNotEmpty())
                                <div class="row g-2 mt-2">
                                    @foreach($stop->dropoffConsignments as $consignment)
                                        <div class="col-md-6">
                                            <div class="border rounded p-2">
                                                <div class="fw-semibold">{{ $consignment->consignment_number }}</div>
                                                <div class="text-secondary small">{{ $consignment->owner_name }} · {{ number_format((float) $consignment->weight_kg, 2) }} kg</div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @endif
                            @if(!in_array($trip->status, ['completed','cancelled'], true) && !in_array($stop->status, ['completed','skipped'], true))
                                <div class="d-flex flex-wrap gap-2 mt-3">
                                    @if($stop->status === 'pending')
                                        <form method="POST" action="{{ route('dispatcher.trips.stops.status', [$trip, $stop]) }}">
                                            @csrf
                                            <input type="hidden" name="status" value="arrived">
                                            <button class="btn btn-sm btn-success">Mark reached</button>
                                        </form>
                                    @endif
                                    <form method="POST" action="{{ route('dispatcher.trips.stops.status', [$trip, $stop]) }}">
                                        @csrf
                                        <input type="hidden" name="status" value="completed">
                                        <button class="btn btn-sm btn-primary">Complete stop</button>
                                    </form>
                                    <form method="POST" action="{{ route('dispatcher.trips.stops.status', [$trip, $stop]) }}" onsubmit="return confirm('Bypass this route stop?')">
                                        @csrf
                                        <input type="hidden" name="status" value="skipped">
                                        <input type="hidden" name="notes" value="Stop bypassed by operations.">
                                        <button class="btn btn-sm">Bypass stop</button>
                                    </form>
                                </div>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">No route stops defined yet.</div>
                    @endforelse
                </div>
                @if(!in_array($trip->status, ['delivered', 'completed', 'cancelled'], true))
                    <form method="POST" action="{{ route('dispatcher.trips.stops.store', $trip) }}" class="card-body border-top">
                        @csrf
                        <div class="subheader mb-2">Add intermediate stop</div>
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input name="location" class="form-control" placeholder="Morogoro, Iringa, Dodoma" required>
                            </div>
                            <div class="col-md-4">
                                <input type="datetime-local" name="planned_arrival_at" class="form-control">
                            </div>
                            <div class="col-md-3">
                                <button class="btn w-100">Add stop</button>
                            </div>
                            <div class="col-12">
                                <input name="notes" class="form-control" placeholder="Optional notes for this stop">
                                <div class="form-hint">The stop is inserted before the final destination. Cargo with matching destination is linked to it automatically.</div>
                            </div>
                        </div>
                    </form>
                @endif
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Delivery proof / ePOD</h3>
                    @if($trip->proofOfDelivery)
                        <span class="badge bg-success-lt ms-auto">Captured</span>
                    @else
                        <span class="badge bg-secondary-lt ms-auto">Waiting</span>
                    @endif
                </div>
                @if($trip->proofOfDelivery)
                    @php $pod = $trip->proofOfDelivery; @endphp
                    <div class="card-body">
                        <div class="row g-3">
                            <div class="col-md-4"><div class="subheader">Signed by</div><div class="fw-semibold">{{ $pod->signed_by_name }}</div><div class="text-secondary small">{{ $pod->signed_by_phone ?: 'Phone not captured' }}</div></div>
                            <div class="col-md-4"><div class="subheader">Delivery type</div>{{ ucwords(str_replace('_', ' ', $pod->delivery_type)) }}</div>
                            <div class="col-md-4"><div class="subheader">Delivered at</div>{{ $pod->delivered_at?->format('M d, Y H:i') ?? 'Not set' }}</div>
                            <div class="col-md-4"><div class="subheader">Cargo condition</div>{{ ucwords(str_replace('_', ' ', $pod->cargo_condition ?? 'not recorded')) }}</div>
                            <div class="col-md-8"><div class="subheader">Delivery location</div>{{ $pod->delivery_location_name ?: $trip->destination_location }}</div>
                            @if($pod->damage_description)
                                <div class="col-12"><div class="subheader">Exception notes</div><div class="text-secondary">{{ $pod->damage_description }}</div></div>
                            @endif
                        </div>
                        <div class="d-flex flex-wrap gap-2 mt-3">
                            @foreach(['delivery_photo_url' => 'Delivery photo', 'seal_photo_url' => 'Seal photo', 'cargo_photo_url' => 'Cargo photo', 'signer_photo_url' => 'Signer photo'] as $field => $label)
                                @if($pod->{$field})
                                    <a class="btn btn-sm" href="{{ asset('storage/'.$pod->{$field}) }}" target="_blank" rel="noopener">{{ $label }}</a>
                                @endif
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="card-body text-secondary">No signed proof has been captured for this trip yet.</div>
                @endif
            </div>

            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Status Timeline</h3></div>
                <div class="list-group list-group-flush">
                    @forelse($trip->statusHistory as $history)
                        <div class="list-group-item"><div class="row align-items-center"><div class="col"><div class="fw-semibold">{{ str_replace('_', ' ', $history->status) }}</div><div class="text-secondary">{{ $history->notes }}</div></div><div class="col-auto text-secondary">{{ $history->created_at->format('M d, H:i') }}</div></div></div>
                    @empty
                        <div class="list-group-item text-secondary">No status history yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Driver location trail</h3>
                    <div class="card-actions"><span class="badge bg-blue-lt">{{ $trip->gpsLogs->count() }} pings</span></div>
                </div>
                <div class="list-group list-group-flush">
                    @forelse($trip->gpsLogs as $log)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">{{ $log->recorded_at?->format('M d, H:i') ?? $log->created_at->format('M d, H:i') }}</div>
                                    <div class="text-secondary">Accuracy {{ $log->accuracy_meters ? number_format((float) $log->accuracy_meters).' m' : 'not reported' }} @if($log->speed_kmh) &middot; {{ number_format((float) $log->speed_kmh) }} km/h @endif</div>
                                </div>
                                <a class="btn btn-sm" target="_blank" rel="noopener" href="https://www.openstreetmap.org/?mlat={{ $log->lat }}&mlon={{ $log->lng }}#map=13/{{ $log->lat }}/{{ $log->lng }}">Map</a>
                            </div>
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">No GPS pings recorded yet.</div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Consignments on this trip</h3>
                    <div class="card-actions"><span class="badge bg-primary-lt">{{ $trip->load_type_label }}</span></div>
                </div>
                <div class="table-responsive">
                    <table class="table table-vcenter card-table">
                        <thead><tr><th>Tracking</th><th>Owner</th><th>Consignee</th><th>Load</th><th>Status</th></tr></thead>
                        <tbody>
                            @forelse($trip->consignments as $consignment)
                                <tr>
                                    <td><div class="fw-semibold">{{ $consignment->consignment_number }}</div><div class="text-secondary">{{ $consignment->tracking_number }}</div></td>
                                    <td><span class="badge bg-{{ $consignment->cargo_owner_type === 'enterprise' ? 'azure' : 'green' }}-lt">{{ $consignment->owner_type_label }}</span><div class="mt-1">{{ $consignment->owner_name }}</div></td>
                                    <td>{{ $consignment->consignee_name ?: $trip->destination_location }}<div class="text-secondary">{{ $consignment->dropoffStop?->location ?: $trip->destination_location }} · {{ $consignment->consignee_phone }}</div></td>
                                    <td>{{ number_format((float)$consignment->weight_kg, 2) }} kg<div class="text-secondary">{{ $consignment->currency }} {{ number_format((float)$consignment->freight_charge) }}</div></td>
                                    <td><span class="badge bg-secondary-lt">{{ ucwords(str_replace('_', ' ', $consignment->status)) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-center text-secondary py-4">No consignments linked to this trip.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if($trip->manifests->isNotEmpty())
                    <div class="card-body border-top">
                        <div class="subheader mb-2">Manifest grouping</div>
                        @foreach($trip->manifests as $manifest)
                            <div class="d-flex justify-content-between border-bottom py-2">
                                <div><div class="fw-semibold">{{ $manifest->manifest_number }}</div><div class="text-secondary">{{ $manifest->waybills->count() }} consignments scanned</div></div>
                                <span class="badge bg-{{ $manifest->status_badge }}-lt align-self-center">{{ $manifest->status }}</span>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <div class="col-lg-5">
            {{-- All dispatcher actions live in one tabbed card instead of four stacked forms --}}
            <div class="card mb-3">
                <div class="card-header">
                    <h3 class="card-title">Trip actions</h3>
                </div>
                <ul class="nav nav-tabs px-3 pt-2" data-bs-toggle="tabs">
                    @unless($isClosedTrip)
                        <li class="nav-item"><a href="#tab-reschedule" class="nav-link active" data-bs-toggle="tab">Reschedule</a></li>
                    @endunless
                    <li class="nav-item"><a href="#tab-status" class="nav-link @if($isClosedTrip) active @endif" data-bs-toggle="tab">{{ $isClosedTrip ? 'Refine record' : 'Update movement' }}</a></li>
                    @unless($isClosedTrip)
                        <li class="nav-item"><a href="#tab-reassign" class="nav-link" data-bs-toggle="tab">Reassign</a></li>
                        <li class="nav-item"><a href="#tab-exception" class="nav-link" data-bs-toggle="tab">Record exception</a></li>
                    @endunless
                </ul>
                <div class="tab-content">
                    @unless($isClosedTrip)
                    <div class="tab-pane active show" id="tab-reschedule">
                        <form method="POST" action="{{ route('dispatcher.trips.reschedule', $trip) }}">
                            @csrf
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label required">Departure</label><input type="datetime-local" name="planned_departure" class="form-control" value="{{ $trip->planned_departure?->format('Y-m-d\\TH:i') }}" required></div>
                                    <div class="col-md-6"><label class="form-label">Arrival</label><input type="datetime-local" name="planned_arrival" class="form-control" value="{{ $trip->planned_arrival?->format('Y-m-d\\TH:i') }}"></div>
                                </div>
                                <div class="mt-3"><label class="form-label required">Reason</label><textarea name="notes" class="form-control" rows="2" required placeholder="Reason for changing the schedule"></textarea></div>
                            </div>
                            <div class="card-footer text-end"><button class="btn">Update schedule</button></div>
                        </form>
                    </div>
                    @endunless
                    <div class="tab-pane @if($isClosedTrip) active show @endif" id="tab-status">
                        <form method="POST" action="{{ route('dispatcher.trips.status', $trip) }}">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3"><label class="form-label">New status</label><select name="status" class="form-select">@foreach($statuses as $status)<option value="{{ $status }}" @selected($trip->status === $status)>{{ ucwords(str_replace('_', ' ', $status)) }}</option>@endforeach</select></div>
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label">Ending odometer</label><input type="number" step="0.01" name="ending_odometer" class="form-control" value="{{ $trip->ending_odometer }}"></div>
                                    <div class="col-md-6"><label class="form-label">Fuel liters</label><input type="number" step="0.01" name="fuel_consumed_liters" class="form-control" value="{{ $trip->fuel_consumed_liters }}"></div>
                                    <div class="col-12"><div class="alert alert-info mb-0">{{ $isClosedTrip ? 'Use this to refine odometer, fuel, notes, or the final status after review.' : 'Vehicle location comes from the driver phone. Dispatchers only update movement status, odometer, fuel, and notes here.' }}</div></div>
                                </div>
                                <div class="mt-3"><label class="form-label">Notes</label><textarea name="notes" class="form-control" rows="3"></textarea></div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">{{ $isClosedTrip ? 'Save refinement' : 'Update trip' }}</button></div>
                        </form>
                    </div>
                    @unless($isClosedTrip)
                    <div class="tab-pane" id="tab-reassign">
                        <form method="POST" action="{{ route('dispatcher.trips.reassign', $trip) }}">
                            @csrf
                            <div class="card-body">
                                <div class="mb-3"><label class="form-label">Vehicle</label><select name="vehicle_id" class="form-select" required><option value="">Select replacement</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }} &middot; {{ $vehicle->make }} {{ $vehicle->model }}</option>@endforeach</select></div>
                                <div class="mb-3"><label class="form-label">Driver</label><select name="driver_id" class="form-select" required><option value="">Select replacement</option>@foreach($drivers as $driver)<option value="{{ $driver->id }}">{{ $driver->name }} &middot; {{ $driver->phone }}</option>@endforeach</select></div>
                                <label class="form-label">Reason</label><textarea name="notes" class="form-control" rows="3" required></textarea>
                            </div>
                            <div class="card-footer text-end"><button class="btn">Reassign</button></div>
                        </form>
                    </div>
                    <div class="tab-pane" id="tab-exception">
                        <form method="POST" action="{{ route('dispatcher.trips.exceptions.store', $trip) }}">
                            @csrf
                            <div class="card-body">
                                <div class="row g-2">
                                    <div class="col-md-6"><label class="form-label">Type</label><select name="type" class="form-select" required>@foreach(['breakdown','delivery_refusal','customer_cancellation','permit_issue','damage','delay','other'] as $type)<option value="{{ $type }}">{{ ucwords(str_replace('_',' ', $type)) }}</option>@endforeach</select></div>
                                    <div class="col-md-6"><label class="form-label">Severity</label><select name="severity" class="form-select"><option value="medium">Medium</option><option value="low">Low</option><option value="high">High</option><option value="critical">Critical</option></select></div>
                                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control" required></textarea></div>
                                    <div class="col-12"><label class="form-label">Photo URLs</label><input name="photos" class="form-control" placeholder="Comma separated URLs"></div>
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-warning">Record exception</button></div>
                        </form>
                    </div>
                    @endunless
                </div>
            </div>

            <div class="card mb-3">
                <div class="card-header"><h3 class="card-title">Driver pre-trip report</h3>
                    @if($trip->preTripInspection)
                        <div class="card-actions"><span class="badge bg-success-lt">Submitted</span></div>
                    @endif
                </div>
                @if($trip->preTripInspection)
                    @php($inspection = $trip->preTripInspection)
                    <div class="card-body">
                        <div class="row g-3 mb-3">
                            <div class="col-md-4"><div class="subheader">Submitted</div>{{ $inspection->submitted_at?->format('M d, H:i') ?? 'Not set' }}</div>
                            <div class="col-md-4"><div class="subheader">Odometer</div>{{ number_format((float) $inspection->starting_odometer, 1) }} km</div>
                            <div class="col-md-4"><div class="subheader">Fuel</div>{{ $inspection->fuel_level_percent }}%</div>
                        </div>
                        <div class="subheader mb-2">Checklist</div>
                        <div class="row g-2">
                            @foreach(array_merge($inspection->safety_checks ?? [], $inspection->fluid_light_checks ?? []) as $label => $passed)
                                <div class="col-md-6">
                                    <div class="d-flex justify-content-between border rounded p-2">
                                        <span>{{ ucwords(str_replace('_', ' ', $label)) }}</span>
                                        <span class="badge bg-{{ $passed ? 'success' : 'danger' }}-lt">{{ $passed ? 'OK' : 'Check' }}</span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        @if(!empty($inspection->tire_pressures))
                            <div class="subheader mt-3 mb-2">Tire readings</div>
                            <div class="row g-2">
                                @foreach($inspection->tire_pressures as $label => $value)
                                    <div class="col-md-4"><div class="border rounded p-2"><div class="text-secondary small">{{ ucwords(str_replace('_', ' ', $label)) }}</div><div class="fw-semibold">{{ $value }} PSI</div></div></div>
                                @endforeach
                            </div>
                        @endif
                        @if(!empty($inspection->walkaround_photos))
                            <div class="subheader mt-3 mb-2">Photos</div>
                            <div class="row g-2">
                                @foreach($inspection->walkaround_photos as $label => $photo)
                                    <div class="col-6"><a href="{{ asset($photo) }}" target="_blank" rel="noopener" class="btn w-100">{{ ucwords(str_replace('_', ' ', $label)) }}</a></div>
                                @endforeach
                            </div>
                        @endif
                        @if($inspection->notes)
                            <div class="alert alert-info mt-3 mb-0">{{ $inspection->notes }}</div>
                        @endif
                    </div>
                @else
                    <div class="card-body text-secondary">The driver has not submitted the pre-trip checklist yet.</div>
                @endif
            </div>

            <div class="card mb-3" id="sos-alerts">
                <div class="card-header"><h3 class="card-title">SOS alerts</h3></div>
                <div class="list-group list-group-flush">
                    @forelse($trip->sosAlerts as $alert)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3"><div class="fw-semibold">{{ $alert->message }}</div><span class="badge bg-{{ $alert->status === 'open' ? 'danger' : 'success' }}-lt">{{ $alert->status }}</span></div>
                            <div class="text-secondary">{{ $alert->created_at->format('M d, H:i') }} &middot; {{ $alert->location_lat }}, {{ $alert->location_lng }}</div>
                            @if($alert->status === 'open')
                                <form method="POST" action="{{ route('dispatcher.sos.acknowledge', $alert) }}" class="mt-2">@csrf<button class="btn btn-sm btn-danger">Acknowledge</button></form>
                            @elseif($alert->status === 'acknowledged')
                                <form method="POST" action="{{ route('dispatcher.sos.resolve', $alert) }}" class="mt-2 d-flex gap-2">@csrf<input name="resolution_notes" class="form-control form-control-sm" placeholder="Resolution notes" required><button class="btn btn-sm">Resolve</button></form>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">No SOS alerts for this trip.</div>
                    @endforelse
                </div>
            </div>

            <div class="card">
                <div class="card-header"><h3 class="card-title">Incident & exception reports</h3></div>
                <div class="list-group list-group-flush">
                    @forelse($trip->exceptionReports as $report)
                        <div class="list-group-item">
                            <div class="d-flex justify-content-between gap-3">
                                <div>
                                    <div class="fw-semibold">{{ ucwords(str_replace('_',' ', $report->type)) }}</div>
                                    <div class="text-secondary">{{ $report->description }}</div>
                                    <div class="text-secondary small">{{ $report->created_at->format('M d, H:i') }} &middot; {{ $report->location_lat ?: 'No lat' }}, {{ $report->location_lng ?: 'No lng' }}</div>
                                </div>
                                <div class="text-end">
                                    <span class="badge bg-warning-lt">{{ $report->severity }}</span>
                                    <div class="mt-1"><span class="badge bg-{{ $report->status === 'open' ? 'danger' : ($report->status === 'actioned' ? 'blue' : 'success') }}-lt">{{ ucwords($report->status) }}</span></div>
                                </div>
                            </div>
                            @if($report->status === 'open' && in_array($report->type, ['accident','breakdown','theft','fire','other'], true))
                                <div class="border-top mt-3 pt-3">
                                    <div class="subheader mb-2">Dispatcher review</div>
                                    <form method="POST" action="{{ route('dispatcher.incidents.repair', $report) }}" class="mb-2">
                                        @csrf
                                        <input type="hidden" name="create_workshop_request" value="1">
                                        <div class="input-group">
                                            <input name="notes" class="form-control" placeholder="Repair notes, mechanic sent, parts needed" required>
                                            <button class="btn btn-success">Repair on site</button>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('dispatcher.incidents.transfer', $report) }}" class="mb-2">
                                        @csrf
                                        <div class="row g-2">
                                            <div class="col-md-4"><select name="vehicle_id" class="form-select" required><option value="">New vehicle</option>@foreach($vehicles as $vehicle)<option value="{{ $vehicle->id }}">{{ $vehicle->registration_number }}</option>@endforeach</select></div>
                                            <div class="col-md-4"><select name="driver_id" class="form-select" required><option value="">New driver</option>@foreach($drivers as $driver)<option value="{{ $driver->id }}">{{ $driver->name }}</option>@endforeach</select></div>
                                            <div class="col-md-4"><input name="notes" class="form-control" placeholder="Transfer reason" required></div>
                                            <div class="col-12 text-end"><button class="btn btn-primary">Transfer cargo</button></div>
                                        </div>
                                    </form>
                                    <form method="POST" action="{{ route('dispatcher.incidents.terminate', $report) }}" class="d-flex gap-2">
                                        @csrf
                                        <input name="notes" class="form-control" placeholder="Termination and investigation notes" required>
                                        <button class="btn btn-outline-danger">End trip</button>
                                    </form>
                                </div>
                            @elseif($report->resolution_notes)
                                <div class="text-secondary mt-2">{{ $report->resolution_notes }}</div>
                            @endif
                        </div>
                    @empty
                        <div class="list-group-item text-secondary">No exceptions recorded.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div></div>
@endsection
