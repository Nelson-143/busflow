@extends('layouts.tabler')

@section('title', 'Warehouse')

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
<div class="page-header d-print-none">
    <div class="container-xl">
        <div class="row g-2 align-items-center">
            <div class="col">
                <div class="page-pretitle">Warehouse operations</div>
                <h2 class="page-title">{{ $warehouse?->name ?? 'Warehouse Setup' }}</h2>
                <div class="text-secondary mt-1">{{ $warehouse?->location ?? 'Create a warehouse, zones, and storage locations to begin physical inventory tracking.' }}</div>
            </div>
        </div>
    </div>
</div>

<div class="page-body">
    <div class="container-xl">
        @if(session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
        @if(isset($errors) && $errors->any())<div class="alert alert-danger"><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="row row-cards mb-3">
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Warehouses</div><div class="h1 mb-1">{{ $stats['warehouses'] }}</div><div class="text-secondary">Configured sites</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Zones</div><div class="h1 mb-1">{{ $stats['zones'] }}</div><div class="text-secondary">Storage areas</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Occupancy</div><div class="h1 mb-1">{{ $stats['occupied'] }}/{{ $stats['locations'] }}</div><div class="text-secondary">Locations used</div></div></div></div>
            <div class="col-sm-6 col-lg-3"><div class="card card-sm"><div class="card-body"><div class="subheader">Stock removal approvals</div><div class="h1 mb-1">{{ $stats['pending_write_offs'] }}</div><div class="text-secondary">Pending owner review</div></div></div></div>
        </div>

        <div class="row row-cards">
            <div class="col-lg-4">
                <form method="POST" action="{{ route('warehouse.warehouses.store') }}" class="card mb-3">
                    @csrf
                    <div class="card-header"><h3 class="card-title">Create warehouse</h3></div>
                    <div class="card-body">
                        <div class="mb-2"><label class="form-label required">Name</label><input name="name" class="form-control" required></div>
                        <div class="mb-2"><label class="form-label">Location</label><input name="location" class="form-control"></div>
                        <div class="mb-2"><label class="form-label">Manager</label><select name="manager_id" class="form-select"><option value="">Not assigned</option>@foreach($managers as $manager)<option value="{{ $manager->id }}">{{ $manager->name }}</option>@endforeach</select></div>
                        <div class="row g-2">
                            <div class="col-6"><label class="form-label">Pallet capacity</label><input type="number" min="0" name="capacity_pallets" class="form-control" value="0"></div>
                            <div class="col-6"><label class="form-label">Parcel capacity</label><input type="number" min="0" name="capacity_parcels" class="form-control" value="0"></div>
                        </div>
                    </div>
                    <div class="card-footer text-end"><button class="btn btn-primary">Save warehouse</button></div>
                </form>

                <div class="card">
                    <div class="card-header"><h3 class="card-title">Warehouses</h3></div>
                    <div class="list-group list-group-flush">
                        @forelse($warehouses as $site)
                            <a href="{{ request()->fullUrlWithQuery(['warehouse_id' => $site->id]) }}" class="list-group-item list-group-item-action {{ $warehouse?->id === $site->id ? 'active' : '' }}">
                                <div class="fw-semibold">{{ $site->name }}</div>
                                <div class="text-secondary">{{ $site->zones_count }} zones · {{ $site->inventory_items_count }} items</div>
                            </a>
                        @empty
                            <div class="list-group-item text-secondary">No warehouses yet.</div>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col-lg-8">
                @if($warehouse)
                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Storage zones</h3></div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead><tr><th>Zone</th><th>Type</th><th>Locations</th><th>Space used</th><th>Temperature range</th></tr></thead>
                                <tbody>
                                @forelse($zones as $zone)
                                    <tr>
                                        <td class="fw-semibold">{{ $zone->name }}</td>
                                        <td>{{ $zone->type_label }}</td>
                                        <td>{{ $zone->locations_count }}</td>
                                        <td style="min-width:180px"><div class="progress progress-sm"><div class="progress-bar" style="width: {{ $zone->utilization_percent }}%"></div></div><div class="text-secondary mt-1">{{ $zone->current_occupancy }}/{{ $zone->capacity }}</div></td>
                                        <td>{{ in_array($zone->type, ['cold_storage','freezer']) ? ($zone->temperature_min.' to '.$zone->temperature_max.' C') : 'Not monitored' }}</td>
                                    </tr>
                                @empty
                                    <tr><td colspan="5" class="text-center text-secondary py-4">No zones configured.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="row row-cards mb-3">
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('warehouse.zones.store', $warehouse) }}" class="card h-100">
                                @csrf
                                <div class="card-header"><h3 class="card-title">Add zone</h3></div>
                                <div class="card-body">
                                    <div class="mb-2"><label class="form-label required">Name</label><input name="name" class="form-control" placeholder="Zone A" required></div>
                                    <div class="mb-2"><label class="form-label required">Type</label><select name="type" class="form-select">@foreach(['parcel_shelf','pallet_rack','cold_storage','freezer','hazardous','high_value','yard'] as $type)<option value="{{ $type }}">{{ ucwords(str_replace('_',' ',$type)) }}</option>@endforeach</select></div>
                                    <div class="mb-2"><label class="form-label required">Capacity</label><input type="number" min="0" name="capacity" class="form-control" value="0" required></div>
                                    <div class="row g-2">
                                        <div class="col-6"><label class="form-label">Min C</label><input type="number" step="0.01" name="temperature_min" class="form-control"></div>
                                        <div class="col-6"><label class="form-label">Max C</label><input type="number" step="0.01" name="temperature_max" class="form-control"></div>
                                    </div>
                                </div>
                                <div class="card-footer text-end"><button class="btn btn-primary">Save zone</button></div>
                            </form>
                        </div>
                        <div class="col-md-6">
                            <form method="POST" action="{{ route('warehouse.locations.store', $warehouse) }}" class="card h-100">
                                @csrf
                                <div class="card-header"><h3 class="card-title">Add location</h3></div>
                                <div class="card-body">
                                    <div class="mb-2"><label class="form-label required">Zone</label><select name="storage_zone_id" class="form-select">@foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach</select></div>
                                    <div class="mb-2"><label class="form-label required">Location code</label><input name="location_code" class="form-control" placeholder="A1-03-42" required></div>
                                    <div class="mb-2"><label class="form-label required">Type</label><select name="type" class="form-select">@foreach(['shelf','rack','pallet_position','container_pad','bin'] as $type)<option value="{{ $type }}">{{ ucwords(str_replace('_',' ',$type)) }}</option>@endforeach</select></div>
                                </div>
                                <div class="card-footer text-end"><button class="btn btn-primary">Save location</button></div>
                            </form>
                        </div>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Receive inventory</h3></div>
                        <form method="POST" action="{{ route('warehouse.inventory.store', $warehouse) }}">
                            @csrf
                            <div class="card-body">
                                <div class="row g-3">
                                    <div class="col-md-3"><label class="form-label required">Zone</label><select name="storage_zone_id" class="form-select">@foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach</select></div>
                                    <div class="col-md-3"><label class="form-label required">Empty location</label><select name="storage_location_id" class="form-select">@foreach($locations->where('is_occupied', false) as $location)<option value="{{ $location->id }}">{{ $location->location_code }} · {{ $location->zone?->name }}</option>@endforeach</select></div>
                                    <div class="col-md-3"><label class="form-label required">Stock source</label><select name="entity_type" class="form-select"><option value="waybill">Parcel waybill</option><option value="shipment_order">Customer booking</option><option value="container">Container</option><option value="manual">Manual stock</option></select></div>
                                    <div class="col-md-3"><label class="form-label">Reference number</label><input name="entity_id" class="form-control" placeholder="Tracking, order, or container"></div>
                                    <div class="col-md-3"><label class="form-label">SKU</label><input name="sku" class="form-control"></div>
                                    <div class="col-md-5"><label class="form-label required">Item name</label><input name="name" class="form-control" required></div>
                                    <div class="col-md-2"><label class="form-label required">Quantity</label><input type="number" step="0.01" min="0.01" name="quantity_on_hand" class="form-control" required></div>
                                    <div class="col-md-2"><label class="form-label required">Unit</label><select name="unit" id="unit" class="form-select">@foreach(['pcs'=>'Pieces','kg'=>'Kg','liters'=>'Liters','boxes'=>'Boxes','unit'=>'Unit','pallet'=>'Pallet','container'=>'Container','other'=>'Other'] as $unit=>$label)<option value="{{ $unit }}" @selected(old('unit', 'pcs') === $unit)>{{ $label }}</option>@endforeach</select></div>
                                    <div class="col-md-3"><label class="form-label">Batch</label><input name="batch_number" class="form-control"></div>
                                    <div class="col-md-3"><label class="form-label">Expiry</label><input type="date" name="expiry_date" class="form-control"></div>
                                    <div class="col-md-3"><label class="form-label">Value</label><input type="number" step="0.01" min="0" name="declared_value" class="form-control" value="0"></div>
                                    <div class="col-md-3"><label class="form-label">Manufactured</label><input type="date" name="manufacture_date" class="form-control"></div>
                                    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="2" class="form-control"></textarea></div>
                                </div>
                            </div>
                            <div class="card-footer text-end"><button class="btn btn-primary">Receive into storage</button></div>
                            <div class="modal modal-blur fade tf-soft-modal" id="customUnitModal" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-dialog-centered">
                                    <div class="modal-content">
                                        <div class="modal-header"><h5 class="modal-title">Unit name</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button></div>
                                        <div class="modal-body"><label class="form-label">Unit name</label><input name="custom_unit" id="custom_unit" value="{{ old('custom_unit') }}" class="form-control"></div>
                                        <div class="modal-footer"><button type="button" class="btn" id="cancelCustomUnit" data-bs-dismiss="modal">Cancel</button><button type="button" class="btn btn-primary" data-bs-dismiss="modal">Use this</button></div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>

                    <div class="card mb-3">
                        <div class="card-header"><h3 class="card-title">Inventory in storage</h3></div>
                        <div class="table-responsive">
                            <table class="table table-vcenter card-table">
                                <thead><tr><th>Item</th><th>Location</th><th>Quantity</th><th>Status</th><th>Expiry</th><th>Move / Load / Remove</th></tr></thead>
                                <tbody>
                                @forelse($inventory as $item)
                                    <tr>
                                        <td><div class="fw-semibold">{{ $item->name }}</div><div class="text-secondary">{{ $item->sku }} · {{ str_replace('_',' ', $item->entity_type) }}</div></td>
                                        <td>{{ $item->location?->location_code ?? $item->location_in_warehouse }}<div class="text-secondary">{{ $item->zone?->name }}</div></td>
                                        <td>{{ number_format((float)$item->quantity_on_hand, 2) }} {{ $item->unit }}</td>
                                        <td><span class="badge bg-{{ $item->status === 'damaged' ? 'danger' : ($item->status === 'loaded' ? 'success' : 'primary') }}-lt">{{ str_replace('_',' ', $item->status) }}</span></td>
                                        <td>{{ $item->expiry_date?->format('M d, Y') ?? 'No expiry' }}</td>
                                        <td style="min-width:360px">
                                            @if($item->status !== 'loaded')
                                                <form method="POST" action="{{ route('warehouse.inventory.transfer', $item) }}" class="d-flex gap-2 mb-2">
                                                    @csrf
                                                    <select name="to_location_id" class="form-select form-select-sm">@foreach($locations->where('is_occupied', false) as $location)<option value="{{ $location->id }}">{{ $location->location_code }}</option>@endforeach</select>
                                                    <button class="btn btn-sm">Move</button>
                                                </form>
                                                <div class="d-flex gap-2 mb-2">
                                                    <form method="POST" action="{{ route('warehouse.inventory.loaded', $item) }}">@csrf<button class="btn btn-sm btn-outline-success">Mark loaded</button></form>
                                                    <button class="btn btn-sm btn-outline-danger" type="button" data-bs-toggle="collapse" data-bs-target="#writeOff{{ $item->id }}">Remove stock</button>
                                                </div>
                                                <div class="collapse" id="writeOff{{ $item->id }}">
                                                    <form method="POST" action="{{ route('warehouse.write-offs.request', $item) }}" class="border rounded p-2 bg-light">
                                                        @csrf
                                                        <div class="row g-2">
                                                            <div class="col-4"><input type="number" step="0.01" min="0.01" max="{{ $item->quantity_on_hand }}" name="quantity" class="form-control form-control-sm" value="{{ $item->quantity_on_hand }}" required></div>
                                                            <div class="col-4"><input type="number" step="0.01" min="0" name="amount" class="form-control form-control-sm" placeholder="Value" required></div>
                                                            <div class="col-4"><button class="btn btn-sm btn-danger w-100">Request</button></div>
                                                            <div class="col-12"><input name="reason" class="form-control form-control-sm" placeholder="Reason for removing stock" required></div>
                                                        </div>
                                                        <div class="text-secondary small mt-1">Owner approval is required above {{ number_format($writeOffThreshold, 2) }}.</div>
                                                    </form>
                                                </div>
                                            @else
                                                <span class="text-secondary">Loaded</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="text-center text-secondary py-4">No inventory in this warehouse yet.</td></tr>
                                @endforelse
                                </tbody>
                            </table>
                        </div>
                        @if(method_exists($inventory, 'links'))<div class="card-footer">{{ $inventory->links() }}</div>@endif
                    </div>

                    <div class="row row-cards mb-3">
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Stock checks</h3></div>
                                <div class="card-body">
                                    <form method="POST" action="{{ route('warehouse.cycle-counts.store', $warehouse) }}" class="row g-2">
                                        @csrf
                                        <div class="col-md-5">
                                            <label class="form-label">Zone</label>
                                            <select name="storage_zone_id" class="form-select">
                                                <option value="">Whole warehouse</option>
                                                @foreach($zones as $zone)<option value="{{ $zone->id }}">{{ $zone->name }}</option>@endforeach
                                            </select>
                                        </div>
                                        <div class="col-md-4"><label class="form-label">Check date</label><input type="date" name="scheduled_date" class="form-control" value="{{ now()->toDateString() }}"></div>
                                        <div class="col-md-3 d-flex align-items-end"><button class="btn btn-primary w-100">Open count</button></div>
                                        <div class="col-12"><textarea name="notes" rows="2" class="form-control" placeholder="Notes for the counter"></textarea></div>
                                    </form>
                                </div>
                                <div class="list-group list-group-flush">
                                    @forelse($cycleCounts as $count)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between gap-3">
                                                <div>
                                                    <div class="fw-semibold">{{ $count->count_number }} · {{ $count->zone?->name ?? 'Whole warehouse' }}</div>
                                                    <div class="text-secondary">{{ ucfirst(str_replace('_',' ', $count->status)) }} · {{ $count->items->count() }} items · {{ $count->discrepancies_count }} discrepancies</div>
                                                </div>
                                                @if($count->status === 'scheduled')
                                                    <form method="POST" action="{{ route('warehouse.cycle-counts.start', $count) }}">@csrf<button class="btn btn-sm">Start</button></form>
                                                @endif
                                            </div>
                                            @if(in_array($count->status, ['scheduled','in_progress'], true))
                                                <form method="POST" action="{{ route('warehouse.cycle-counts.record', $count) }}" class="mt-3">
                                                    @csrf
                                                    <div class="table-responsive">
                                                        <table class="table table-sm">
                                                            <thead><tr><th>Item</th><th>Expected</th><th>Counted</th><th>Reason</th></tr></thead>
                                                            <tbody>
                                                            @foreach($count->items as $countItem)
                                                                <tr>
                                                                    <td>{{ $countItem->inventoryItem?->name }}<div class="text-secondary">{{ $countItem->inventoryItem?->location?->location_code }}</div></td>
                                                                    <td>{{ number_format((float)$countItem->expected_quantity, 2) }}</td>
                                                                    <td><input type="number" step="0.01" min="0" name="counts[{{ $countItem->id }}][counted_quantity]" class="form-control form-control-sm" value="{{ $countItem->counted_quantity ?? $countItem->expected_quantity }}" required></td>
                                                                    <td><input name="counts[{{ $countItem->id }}][reason]" class="form-control form-control-sm" value="{{ $countItem->reason }}"></td>
                                                                </tr>
                                                            @endforeach
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="text-end"><button class="btn btn-sm btn-primary">Complete count</button></div>
                                                </form>
                                            @endif
                                        </div>
                                    @empty
                                        <div class="list-group-item text-secondary">No stock checks yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card h-100">
                                <div class="card-header"><h3 class="card-title">Stock removal approvals</h3></div>
                                <div class="card-body text-secondary">
                                    Requests above {{ number_format($writeOffThreshold, 2) }} wait for owner approval. Approved requests still need processing so stock only changes after a deliberate final step.
                                </div>
                                <div class="table-responsive">
                                    <table class="table table-vcenter card-table">
                                        <thead><tr><th>Item</th><th>Quantity / Value</th><th>Status</th><th>Action</th></tr></thead>
                                        <tbody>
                                        @forelse($writeOffRequests as $request)
                                            <tr>
                                                <td><div class="fw-semibold">{{ $request->inventoryItem?->name }}</div><div class="text-secondary">{{ $request->reason }}</div></td>
                                                <td>{{ number_format((float)$request->quantity, 2) }} · {{ number_format((float)$request->amount, 2) }}</td>
                                                <td><span class="badge bg-{{ $request->status === 'rejected' ? 'danger' : ($request->status === 'processed' ? 'success' : 'warning') }}-lt">{{ ucfirst($request->status) }}</span></td>
                                                <td style="min-width:190px">
                                                    @if($request->status === 'pending')
                                                        <form method="POST" action="{{ route('warehouse.write-offs.approve', $request) }}" class="d-inline">@csrf<button class="btn btn-sm btn-primary">Approve</button></form>
                                                        <form method="POST" action="{{ route('warehouse.write-offs.reject', $request) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-danger">Reject</button></form>
                                                    @elseif($request->status === 'approved')
                                                        <form method="POST" action="{{ route('warehouse.write-offs.process', $request) }}">@csrf<button class="btn btn-sm btn-success">Process</button></form>
                                                    @else
                                                        <span class="text-secondary">{{ $request->processed_at?->format('M d, H:i') ?? $request->approved_at?->format('M d, H:i') }}</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-secondary py-4">No stock removal requests yet.</td></tr>
                                        @endforelse
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row row-cards">
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Recent movements</h3></div>
                                <div class="list-group list-group-flush">
                                    @forelse($recentMovements as $movement)
                                        <div class="list-group-item">
                                            <div class="fw-semibold">{{ ucwords(str_replace('_',' ', $movement->movement_type)) }} · {{ $movement->inventoryItem?->name }}</div>
                                            <div class="text-secondary">{{ $movement->fromLocation?->location_code ?? 'Receiving' }} to {{ $movement->toLocation?->location_code ?? 'Outbound' }} · {{ $movement->created_at->format('M d, H:i') }}</div>
                                        </div>
                                    @empty
                                        <div class="list-group-item text-secondary">No movements yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-6">
                            <div class="card">
                                <div class="card-header"><h3 class="card-title">Cold storage readings</h3></div>
                                <div class="card-body">
                                    <form method="POST" action="{{ $coldZones->first() ? route('warehouse.cold-log.store', $coldZones->first()) : '#' }}" class="row g-2">
                                        @csrf
                                        <div class="col-12"><select class="form-select" onchange="this.form.action=this.value">@foreach($coldZones as $zone)<option value="{{ route('warehouse.cold-log.store', $zone) }}">{{ $zone->name }}</option>@endforeach</select></div>
                                        <div class="col-5"><input type="number" step="0.01" name="temperature" class="form-control" placeholder="Temperature C" required></div>
                                        <div class="col-5"><input type="number" step="0.01" name="humidity" class="form-control" placeholder="Humidity"></div>
                                        <div class="col-2"><button class="btn btn-primary w-100" @disabled($coldZones->isEmpty())>Save</button></div>
                                    </form>
                                </div>
                                <div class="list-group list-group-flush">
                                    @forelse($coldLogs as $log)
                                        <div class="list-group-item d-flex justify-content-between"><span>{{ $log->zone?->name }}</span><strong>{{ $log->temperature }} C</strong></div>
                                    @empty
                                        <div class="list-group-item text-secondary">No cold readings yet.</div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>
                @else
                    <div class="card"><div class="card-body text-secondary">Create the first warehouse to unlock zones, storage locations, and inventory receiving.</div></div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection

@push('page-scripts')
<script>
document.addEventListener('DOMContentLoaded', () => {
    const unitSelect = document.getElementById('unit');
    const customUnitInput = document.getElementById('custom_unit');
    const customUnitModalElement = document.getElementById('customUnitModal');
    const cancelCustomUnit = document.getElementById('cancelCustomUnit');

    if (!unitSelect || !customUnitModalElement) {
        return;
    }

    const customUnitModal = new bootstrap.Modal(customUnitModalElement);

    unitSelect.addEventListener('change', () => {
        if (unitSelect.value === 'other') {
            customUnitModal.show();
        }
    });

    customUnitModalElement.addEventListener('shown.bs.modal', () => {
        customUnitInput?.focus();
        document.querySelector('.modal-backdrop')?.classList.add('tf-blur-modal-backdrop');
    });

    cancelCustomUnit?.addEventListener('click', () => {
        if (!customUnitInput?.value.trim()) {
            unitSelect.value = 'pcs';
        }
    });

    if (unitSelect.value === 'other' && @json($errors->any())) {
        customUnitModal.show();
    }
});
</script>
@endpush
