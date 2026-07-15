@extends('company.customer.layout')

@section('title', 'New Booking')
@section('heading', $customer->name)

@push('page-styles')
<style>
    .tf-blur-modal-backdrop.modal-backdrop.show {
        opacity: 1;
        background: rgba(16, 24, 40, .42);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
    }

    .tf-soft-modal .modal-content {
        border: 1px solid rgba(255, 255, 255, .55);
        box-shadow: 0 24px 70px rgba(15, 23, 42, .26);
    }
</style>
@endpush

@section('content')
<div class="container-xl">
    <form method="POST" action="{{ route('customer.shipments.store') }}" enctype="multipart/form-data" class="card">@csrf
        <div class="card-header"><h3 class="card-title">Request delivery price</h3></div>
        <div class="card-body"><div class="row g-3">
            <div class="col-12">
                <label class="form-label">Saved route</label>
                <select id="saved_route" class="form-select">
                    <option value="">Choose route or type places below</option>
                    @foreach(($routeOptions ?? []) as $route)
                        @php($routeStops = $route['stops'] ?? [])
                        <option value="{{ $loop->index }}" data-origin="{{ $route['origin'] ?? '' }}" data-destination="{{ $route['destination'] ?? '' }}" data-distance="{{ $route['distance_km'] ?? '' }}" data-stops="{{ implode('|', $routeStops) }}">{{ $route['name'] ?? (($route['origin'] ?? '').' to '.($route['destination'] ?? '')) }} @if($routeStops) · via {{ implode(', ', $routeStops) }} @endif @if(!empty($route['distance_km'])) · {{ $route['distance_km'] }} km @endif</option>
                    @endforeach
                </select>
                <div id="route_stops_preview" class="form-hint mt-1"></div>
            </div>
            <div class="col-md-6"><label class="form-label required">Pickup place</label><input name="origin_location" id="origin_location" value="{{ old('origin_location', $customer->profile?->default_origin) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label required">Delivery place</label><input name="destination_location" id="destination_location" value="{{ old('destination_location', $customer->profile?->default_destination) }}" class="form-control" required></div>
            <div class="col-md-4"><label class="form-label required">Goods type</label><select name="cargo_type" id="cargo_type" class="form-select" required>@foreach(['general'=>'General goods','electronics'=>'Electronics','agriculture'=>'Farm goods','construction'=>'Building materials','fuel'=>'Fuel','other'=>'Other'] as $value=>$label)<option value="{{ $value }}" @selected(old('cargo_type', 'general') === $value)>{{ $label }}</option>@endforeach</select></div>
            <div class="col-md-4">
                <label class="form-label">Cargo measure</label>
                <div class="input-group">
                    <input type="number" step="0.01" name="measurement_quantity" value="{{ old('measurement_quantity', old('weight_kg')) }}" class="form-control">
                    <select name="measurement_unit" class="form-select" style="max-width: 120px">
                        @foreach(['kg' => 'kg', 'tons' => 'tons', 'liters' => 'liters', 'cbm' => 'CBM', 'pallets' => 'pallets', 'pieces' => 'pieces'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('measurement_unit', 'kg') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="col-md-4"><label class="form-label">Weight equivalent (kg)</label><input type="number" step="0.01" name="weight_kg" value="{{ old('weight_kg') }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Volume (CBM)</label><input type="number" step="0.01" name="volume_cbm" value="{{ old('volume_cbm') }}" class="form-control"></div>
            <div class="col-md-4"><label class="form-label">Load type</label><select name="container_type" id="container_type" class="form-select"><option value="" @selected(old('container_type') === null)>Loose or not set</option><option value="loose_cargo" @selected(old('container_type') === 'loose_cargo')>Loose goods</option><option value="20ft" @selected(old('container_type') === '20ft')>20ft container</option><option value="40ft" @selected(old('container_type') === '40ft')>40ft container</option><option value="tanker" @selected(old('container_type') === 'tanker')>Tanker</option><option value="other" @selected(old('container_type') === 'other')>Other</option></select></div>
            <div class="col-md-4"><label class="form-label">Pickup date</label><input type="date" name="requested_pickup_date" class="form-control"></div>
            <div class="col-md-4"><label class="form-label required">Delivery speed</label><select name="priority" class="form-select" required><option value="normal" @selected(old('priority', 'normal') === 'normal')>Normal</option><option value="urgent" @selected(old('priority') === 'urgent')>Urgent</option><option value="express" @selected(old('priority') === 'express')>Express</option></select></div>
            <div class="col-12"><label class="form-label">Goods description</label><textarea name="cargo_description" rows="3" class="form-control">{{ old('cargo_description') }}</textarea></div>
            <div class="col-12"><label class="form-label">Notes</label><textarea name="notes" rows="3" class="form-control">{{ old('notes') }}</textarea></div>
            @if($customer->profile?->allow_document_upload)<div class="col-12"><label class="form-label">Documents</label><input type="file" name="documents[]" class="form-control" multiple></div>@endif
        </div></div>
        <div class="modal modal-blur fade tf-soft-modal" id="customCargoModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Type of goods</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body"><label class="form-label">Goods name</label><input name="custom_cargo_type" id="custom_cargo_type" value="{{ old('custom_cargo_type') }}" class="form-control"></div>
                    <div class="modal-footer"><button type="button" class="btn" id="cancelCustomCargo" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                </div>
            </div>
        </div>
        <div class="modal modal-blur fade tf-soft-modal" id="customLoadModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <div class="modal-header"><h5 class="modal-title">Load name</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                    <div class="modal-body"><label class="form-label">Load name</label><input name="custom_container_type" id="custom_container_type" value="{{ old('custom_container_type') }}" class="form-control"></div>
                    <div class="modal-footer"><button type="button" class="btn" id="cancelCustomLoad" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                </div>
            </div>
        </div>
        <div class="card-footer text-end"><button class="btn btn-primary">Submit request</button></div>
    </form>
</div>
@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const cargoSelect = document.getElementById('cargo_type');
    const customCargoInput = document.getElementById('custom_cargo_type');
    const customCargoModalElement = document.getElementById('customCargoModal');
    const cancelCustomCargo = document.getElementById('cancelCustomCargo');
    const containerSelect = document.getElementById('container_type');
    const customLoadInput = document.getElementById('custom_container_type');
    const customLoadModalElement = document.getElementById('customLoadModal');
    const cancelCustomLoad = document.getElementById('cancelCustomLoad');
    const routeSelect = document.getElementById('saved_route');
    const pickupInput = document.getElementById('origin_location');
    const deliveryInput = document.getElementById('destination_location');
    const stopsPreview = document.getElementById('route_stops_preview');
    const customCargoModal = customCargoModalElement ? new bootstrap.Modal(customCargoModalElement) : null;
    const customLoadModal = customLoadModalElement ? new bootstrap.Modal(customLoadModalElement) : null;

    const blurBackdrop = () => {
        document.querySelector('.modal-backdrop')?.classList.add('tf-blur-modal-backdrop');
    };

    cargoSelect.addEventListener('change', () => {
        if (cargoSelect.value === 'other') {
            customCargoModal?.show();
        }
    });

    containerSelect.addEventListener('change', () => {
        if (containerSelect.value === 'other') {
            customLoadModal?.show();
        }
    });

    customCargoModalElement?.addEventListener('shown.bs.modal', () => {
        customCargoInput?.focus();
        blurBackdrop();
    });

    customLoadModalElement?.addEventListener('shown.bs.modal', () => {
        customLoadInput?.focus();
        blurBackdrop();
    });

    cancelCustomCargo?.addEventListener('click', () => {
        if (!customCargoInput?.value.trim()) {
            cargoSelect.value = 'general';
        }
    });

    cancelCustomLoad?.addEventListener('click', () => {
        if (!customLoadInput?.value.trim()) {
            containerSelect.value = '';
        }
    });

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

    if (cargoSelect.value === 'other' && @json($errors->any())) {
        customCargoModal?.show();
    }

    if (containerSelect.value === 'other' && @json($errors->any())) {
        customLoadModal?.show();
    }
});
</script>
@endpush
