@extends('layouts.tabler')

@section('title', 'Plan Vehicle Load')

@section('content')
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Individual parcels</div>
                <h2 class="page-title">Plan Vehicle Load</h2>
                <div class="text-secondary">Select the route, truck and driver before loading. Parcels are added by scan after the load is created.</div>
            </div>
            <div class="col-auto">
                <a href="{{ route('front-desk.manifests.index') }}" class="btn">Back to loading</a>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @include('company.front-desk.partials.flash')

        <form method="POST" action="{{ route('front-desk.manifests.store') }}" class="card">
            @csrf
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label">Saved route</label>
                        <select id="saved_route" class="form-select">
                            <option value="">Choose route or type places below</option>
                            @foreach(($routeOptions ?? []) as $route)
                                @php($routeStops = $route['stops'] ?? [])
                                <option value="{{ $loop->index }}" data-origin="{{ $route['origin'] ?? '' }}" data-destination="{{ $route['destination'] ?? '' }}" data-stops="{{ implode('|', $routeStops) }}">
                                    {{ $route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? '')) }}
                                    @if($routeStops) · via {{ implode(', ', $routeStops) }} @endif
                                    @if(!empty($route['distance_km'])) · {{ $route['distance_km'] }} km @endif
                                </option>
                            @endforeach
                        </select>
                        <div id="route_stops_preview" class="form-hint mt-1"></div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Loading branch</label>
                        <input name="origin_location" id="origin_location" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Destination branch</label>
                        <input name="destination_location" id="destination_location" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Truck</label>
                        <select name="vehicle_id" class="form-select" required>
                            <option value="">Select loading truck</option>
                            @foreach($vehicles as $vehicle)
                                <option value="{{ $vehicle->id }}" @selected(old('vehicle_id') === $vehicle->id)>
                                    {{ $vehicle->registration_number }} · {{ Str::headline($vehicle->type ?? 'vehicle') }} · {{ $vehicle->current_location ?: 'location not set' }}
                                    @if($vehicle->capacity_kg) · {{ number_format((float) $vehicle->capacity_kg) }} kg @endif
                                </option>
                            @endforeach
                        </select>
                        <div class="form-hint">Only trucks ready for loading are shown. The truck must be at the loading branch.</div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label required">Driver</label>
                        <select name="driver_id" class="form-select" required>
                            <option value="">Select driver</option>
                            @foreach($drivers as $driver)
                                <option value="{{ $driver->id }}" @selected(old('driver_id') === $driver->id)>{{ $driver->name }} · {{ $driver->phone }}</option>
                            @endforeach
                        </select>
                        <div class="form-hint">Only available drivers with valid licenses are shown.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Loading target</label>
                        <input type="number" name="expected_packages" class="form-control" value="{{ old('expected_packages', 0) }}">
                        <div class="form-hint">Optional guide only. Close the load when the truck is physically full or ready.</div>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label">Notes</label>
                        <input name="notes" class="form-control" value="{{ old('notes') }}" placeholder="Optional loading instruction">
                    </div>
                </div>
            </div>
            <div class="card-footer text-end">
                <button class="btn btn-primary">Create and start loading</button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');

    routeSelect?.addEventListener('change', () => {
        const option = routeSelect.selectedOptions[0];

        if (!option?.dataset.origin) {
            if (stopsPreview) {
                stopsPreview.textContent = '';
            }
            return;
        }

        pickupInput.value = option.dataset.origin || '';
        deliveryInput.value = option.dataset.destination || '';

        const stops = (option.dataset.stops || '').split('|').filter(Boolean);
        if (stopsPreview) {
            stopsPreview.textContent = stops.length ? `Route stops: ${stops.join(' -> ')}` : 'Direct route with no saved intermediate stops.';
        }
    });
});
</script>
@endpush
