<?php

namespace App\Http\Controllers\Company\Warehouse;

use App\Http\Controllers\Controller;
use App\Models\ColdStorageLog;
use App\Models\CycleCount;
use App\Models\CycleCountItem;
use App\Models\InventoryItem;
use App\Models\InventoryMovement;
use App\Models\InventoryWriteOffRequest;
use App\Models\ShipmentOrder;
use App\Models\StorageLocation;
use App\Models\StorageZone;
use App\Models\Tenant;
use App\Models\User;
use App\Models\Warehouse;
use App\Support\TenantReference;
use App\Models\Waybill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function dashboard(Request $request): View
    {
        $warehouse = $this->warehouses()->with(['manager', 'zones.locations', 'inventoryItems.zone', 'inventoryItems.location'])->find($request->warehouse_id)
            ?: $this->warehouses()->with(['manager', 'zones.locations', 'inventoryItems.zone', 'inventoryItems.location'])->first();

        return view('company.warehouse.dashboard', [
            'warehouse' => $warehouse,
            'warehouses' => $this->warehouses()->withCount(['zones', 'inventoryItems'])->orderBy('name')->get(),
            'managers' => User::where('tenant_id', $this->tenantId())->whereIn('role', ['warehouse_manager', 'company_admin', 'owner'])->orderBy('name')->get(),
            'zones' => $warehouse ? $warehouse->zones()->withCount(['locations', 'inventoryItems'])->orderBy('name')->get() : collect(),
            'locations' => $warehouse ? $warehouse->locations()->with('zone')->orderBy('location_code')->get() : collect(),
            'inventory' => $warehouse ? $warehouse->inventoryItems()->with(['zone', 'location'])->latest()->paginate(12)->withQueryString() : collect(),
            'recentMovements' => InventoryMovement::where('tenant_id', $this->tenantId())->with(['inventoryItem', 'fromLocation', 'toLocation', 'performer'])->latest()->limit(12)->get(),
            'coldZones' => $warehouse ? $warehouse->zones()->whereIn('type', ['cold_storage', 'freezer'])->orderBy('name')->get() : collect(),
            'coldLogs' => ColdStorageLog::where('tenant_id', $this->tenantId())->with('zone')->latest('recorded_at')->limit(10)->get(),
            'cycleCounts' => $warehouse ? $warehouse->cycleCounts()->with(['zone', 'performer', 'items.inventoryItem.location'])->latest()->limit(5)->get() : collect(),
            'writeOffRequests' => $warehouse ? $warehouse->writeOffRequests()->with(['inventoryItem.location', 'requester', 'approver'])->latest()->limit(10)->get() : collect(),
            'writeOffThreshold' => $this->writeOffThreshold(),
            'waybills' => Waybill::where('tenant_id', $this->tenantId())->whereIn('status', ['received', 'manifested', 'arrived', 'unclaimed'])->latest()->limit(30)->get(),
            'shipments' => ShipmentOrder::where('tenant_id', $this->tenantId())->latest()->limit(30)->get(),
            'stats' => $this->stats($warehouse),
        ]);
    }

    public function storeWarehouse(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'location' => ['nullable', 'string'],
            'manager_id' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'capacity_pallets' => ['nullable', 'integer', 'min:0'],
            'capacity_parcels' => ['nullable', 'integer', 'min:0'],
        ]);

        Warehouse::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'capacity_pallets' => $data['capacity_pallets'] ?? 0,
            'capacity_parcels' => $data['capacity_parcels'] ?? 0,
        ]);

        return back()->with('success', 'Warehouse created.');
    }

    public function storeZone(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $this->ensureWarehouse($warehouse);
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'type' => ['required', Rule::in(['parcel_shelf', 'pallet_rack', 'cold_storage', 'freezer', 'hazardous', 'high_value', 'yard'])],
            'capacity' => ['required', 'integer', 'min:0'],
            'temperature_min' => ['nullable', 'numeric'],
            'temperature_max' => ['nullable', 'numeric'],
            'barcode_scanning' => ['nullable', 'boolean'],
        ]);

        StorageZone::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'warehouse_id' => $warehouse->id,
            'barcode_scanning' => $request->boolean('barcode_scanning', true),
            'is_active' => true,
        ]);

        return back()->with('success', 'Storage zone added.');
    }

    public function storeLocation(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $this->ensureWarehouse($warehouse);
        $data = $request->validate([
            'storage_zone_id' => ['required', Rule::exists('storage_zones', 'id')->where(fn ($query) => $query->where('warehouse_id', $warehouse->id))],
            'location_code' => ['required', 'string', 'max:50'],
            'type' => ['required', Rule::in(['shelf', 'rack', 'pallet_position', 'container_pad', 'bin'])],
        ]);

        StorageLocation::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'warehouse_id' => $warehouse->id,
            'barcode' => 'LOC-'.TenantReference::code($this->tenantId()).'-'.strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $data['location_code'])).'-'.random_int(100, 999),
        ]);

        return back()->with('success', 'Storage location created.');
    }

    public function storeInventory(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $this->ensureWarehouse($warehouse);
        $data = $request->validate([
            'storage_zone_id' => ['required', Rule::exists('storage_zones', 'id')->where(fn ($query) => $query->where('warehouse_id', $warehouse->id))],
            'storage_location_id' => ['required', Rule::exists('storage_locations', 'id')->where(fn ($query) => $query->where('warehouse_id', $warehouse->id)->where('is_occupied', false))],
            'entity_type' => ['required', Rule::in(['waybill', 'shipment_order', 'container', 'manual'])],
            'entity_id' => ['nullable', 'string', 'max:80'],
            'sku' => ['nullable', 'string', 'max:100'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'quantity_on_hand' => ['required', 'numeric', 'min:0.01'],
            'unit' => ['required', Rule::in(['pcs', 'kg', 'liters', 'boxes', 'unit', 'pallet', 'container', 'other'])],
            'custom_unit' => ['nullable', 'required_if:unit,other', 'string', 'max:50'],
            'batch_number' => ['nullable', 'string', 'max:100'],
            'expiry_date' => ['nullable', 'date'],
            'manufacture_date' => ['nullable', 'date'],
        ]);

        if (($data['unit'] ?? null) === 'other') {
            $data['description'] = trim('Unit: '.$data['custom_unit']."\n".($data['description'] ?? ''));
            $data['unit'] = 'unit';
        }
        unset($data['custom_unit']);

        $location = StorageLocation::where('tenant_id', $this->tenantId())->findOrFail($data['storage_location_id']);
        $zone = StorageZone::where('tenant_id', $this->tenantId())->findOrFail($data['storage_zone_id']);

        $item = InventoryItem::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'warehouse_id' => $warehouse->id,
            'sku' => $data['sku'] ?: $this->nextSku($warehouse),
            'quantity_reserved' => 0,
            'location_in_warehouse' => $location->location_code,
            'status' => 'stored',
            'received_at' => now(),
            'stored_at' => now(),
        ]);

        $location->update(['is_occupied' => true, 'current_inventory_item_id' => $item->id]);
        $zone->increment('current_occupancy');
        $this->movement($item, 'receive', null, $location->id, $item->quantity_on_hand, 'Received and stored.');

        return back()->with('success', 'Inventory received into storage.');
    }

    public function transferInventory(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $this->ensureInventory($inventoryItem);
        $data = $request->validate([
            'to_location_id' => ['required', Rule::exists('storage_locations', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('is_occupied', false))],
            'reason' => ['nullable', 'string'],
        ]);

        $fromLocation = $inventoryItem->storage_location_id;
        $toLocation = StorageLocation::where('tenant_id', $this->tenantId())->findOrFail($data['to_location_id']);
        $fromZoneId = $inventoryItem->storage_zone_id;

        if ($fromLocation) {
            StorageLocation::where('id', $fromLocation)->update(['is_occupied' => false, 'current_inventory_item_id' => null]);
        }

        $inventoryItem->update([
            'warehouse_id' => $toLocation->warehouse_id,
            'storage_zone_id' => $toLocation->storage_zone_id,
            'storage_location_id' => $toLocation->id,
            'location_in_warehouse' => $toLocation->location_code,
            'status' => 'stored',
        ]);

        $toLocation->update(['is_occupied' => true, 'current_inventory_item_id' => $inventoryItem->id]);

        if ($fromZoneId && $fromZoneId !== $toLocation->storage_zone_id) {
            StorageZone::where('id', $fromZoneId)->decrement('current_occupancy');
            StorageZone::where('id', $toLocation->storage_zone_id)->increment('current_occupancy');
        }

        $this->movement($inventoryItem, 'transfer', $fromLocation, $toLocation->id, $inventoryItem->quantity_on_hand, $data['reason'] ?? 'Location transfer.');

        return back()->with('success', 'Inventory transferred.');
    }

    public function markLoaded(InventoryItem $inventoryItem): RedirectResponse
    {
        $this->ensureInventory($inventoryItem);
        $locationId = $inventoryItem->storage_location_id;

        $inventoryItem->update(['status' => 'loaded', 'loaded_at' => now()]);

        if ($locationId) {
            StorageLocation::where('id', $locationId)->update(['is_occupied' => false, 'current_inventory_item_id' => null]);
        }

        if ($inventoryItem->storage_zone_id) {
            StorageZone::where('id', $inventoryItem->storage_zone_id)->decrement('current_occupancy');
        }

        $this->movement($inventoryItem, 'load', $locationId, null, $inventoryItem->quantity_on_hand, 'Loaded for dispatch.');

        return back()->with('success', 'Inventory marked loaded and location freed.');
    }

    public function recordColdLog(Request $request, StorageZone $zone): RedirectResponse
    {
        abort_unless($zone->tenant_id === $this->tenantId(), 404);
        abort_unless(in_array($zone->type, ['cold_storage', 'freezer'], true), 422, 'Temperature logs are only for cold storage zones.');

        $data = $request->validate([
            'temperature' => ['required', 'numeric'],
            'humidity' => ['nullable', 'numeric'],
            'recorded_at' => ['nullable', 'date'],
        ]);

        ColdStorageLog::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'storage_zone_id' => $zone->id,
            'recorded_at' => $data['recorded_at'] ?? now(),
            'source' => 'manual',
            'recorded_by' => auth()->id(),
        ]);

        return back()->with('success', 'Cold storage reading recorded.');
    }

    public function storeCycleCount(Request $request, Warehouse $warehouse): RedirectResponse
    {
        $this->ensureWarehouse($warehouse);
        $data = $request->validate([
            'storage_zone_id' => ['nullable', Rule::exists('storage_zones', 'id')->where(fn ($query) => $query->where('warehouse_id', $warehouse->id))],
            'scheduled_date' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $items = $warehouse->inventoryItems()
            ->when($data['storage_zone_id'] ?? null, fn ($query, $zoneId) => $query->where('storage_zone_id', $zoneId))
            ->whereNotIn('status', ['loaded', 'written_off'])
            ->get();

        if ($items->isEmpty()) {
            return back()->withErrors(['cycle_count' => 'No stored inventory is available for this count.']);
        }

        $cycleCount = CycleCount::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'warehouse_id' => $warehouse->id,
            'storage_zone_id' => $data['storage_zone_id'] ?? null,
            'count_number' => $this->nextCycleCountNumber(),
            'scheduled_date' => $data['scheduled_date'] ?? now()->toDateString(),
            'status' => 'scheduled',
            'notes' => $data['notes'] ?? null,
        ]);

        foreach ($items as $item) {
            CycleCountItem::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'cycle_count_id' => $cycleCount->id,
                'inventory_item_id' => $item->id,
                'expected_quantity' => $item->quantity_on_hand,
            ]);
        }

        return back()->with('success', 'Cycle count opened for '.$items->count().' inventory items.');
    }

    public function startCycleCount(CycleCount $cycleCount): RedirectResponse
    {
        $this->ensureCycleCount($cycleCount);

        if ($cycleCount->status === 'scheduled') {
            $cycleCount->update([
                'status' => 'in_progress',
                'started_at' => now(),
                'performed_by' => auth()->id(),
            ]);
        }

        return back()->with('success', 'Cycle count is in progress.');
    }

    public function recordCycleCount(Request $request, CycleCount $cycleCount): RedirectResponse
    {
        $this->ensureCycleCount($cycleCount);
        abort_unless(in_array($cycleCount->status, ['scheduled', 'in_progress'], true), 422, 'This cycle count cannot be edited.');

        $data = $request->validate([
            'counts' => ['required', 'array'],
            'counts.*.counted_quantity' => ['required', 'numeric', 'min:0'],
            'counts.*.reason' => ['nullable', 'string'],
        ]);

        $discrepancies = 0;
        foreach ($data['counts'] as $itemId => $payload) {
            $countItem = $cycleCount->items()->where('tenant_id', $this->tenantId())->findOrFail($itemId);
            $difference = (float) $payload['counted_quantity'] - (float) $countItem->expected_quantity;
            if (abs($difference) > 0.0001) {
                $discrepancies++;
            }

            $countItem->update([
                'counted_quantity' => $payload['counted_quantity'],
                'difference' => $difference,
                'reason' => $payload['reason'] ?? null,
            ]);
        }

        $cycleCount->update([
            'status' => 'completed',
            'started_at' => $cycleCount->started_at ?: now(),
            'completed_at' => now(),
            'performed_by' => auth()->id(),
            'discrepancies_count' => $discrepancies,
        ]);

        return back()->with('success', 'Cycle count completed with '.$discrepancies.' discrepancies.');
    }

    public function requestWriteOff(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $this->ensureInventory($inventoryItem);
        abort_unless($inventoryItem->warehouse_id, 422, 'Inventory must be assigned to a warehouse first.');

        $data = $request->validate([
            'quantity' => ['required', 'numeric', 'min:0.01', 'max:'.$inventoryItem->quantity_on_hand],
            'amount' => ['required', 'numeric', 'min:0'],
            'reason' => ['required', 'string'],
            'evidence_url' => ['nullable', 'string', 'max:255'],
        ]);

        $requiresOwner = (float) $data['amount'] > $this->writeOffThreshold();

        InventoryWriteOffRequest::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'warehouse_id' => $inventoryItem->warehouse_id,
            'inventory_item_id' => $inventoryItem->id,
            'quantity' => $data['quantity'],
            'amount' => $data['amount'],
            'reason' => $data['reason'],
            'evidence_url' => $data['evidence_url'] ?? null,
            'status' => $requiresOwner ? 'pending' : 'approved',
            'requested_by' => auth()->id(),
            'approved_by' => $requiresOwner ? null : auth()->id(),
            'approved_at' => $requiresOwner ? null : now(),
            'owner_approval_required' => $requiresOwner,
            'approval_notes' => $requiresOwner ? 'Waiting for owner approval.' : 'Approved within warehouse threshold.',
        ]);

        return back()->with('success', $requiresOwner ? 'Write-off request sent for owner approval.' : 'Write-off approved within threshold. Process it to update stock.');
    }

    public function approveWriteOff(Request $request, InventoryWriteOffRequest $writeOffRequest): RedirectResponse
    {
        $this->ensureWriteOff($writeOffRequest);
        $data = $request->validate(['approval_notes' => ['nullable', 'string']]);

        $writeOffRequest->update([
            'status' => 'approved',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $data['approval_notes'] ?? 'Approved.',
        ]);

        return back()->with('success', 'Write-off request approved.');
    }

    public function rejectWriteOff(Request $request, InventoryWriteOffRequest $writeOffRequest): RedirectResponse
    {
        $this->ensureWriteOff($writeOffRequest);
        $data = $request->validate(['approval_notes' => ['nullable', 'string']]);

        $writeOffRequest->update([
            'status' => 'rejected',
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'approval_notes' => $data['approval_notes'] ?? 'Rejected.',
        ]);

        return back()->with('success', 'Write-off request rejected.');
    }

    public function processWriteOff(InventoryWriteOffRequest $writeOffRequest): RedirectResponse
    {
        $this->ensureWriteOff($writeOffRequest);
        abort_unless($writeOffRequest->status === 'approved', 422, 'Only approved write-offs can be processed.');

        $item = $writeOffRequest->inventoryItem;
        $remaining = max(0, (float) $item->quantity_on_hand - (float) $writeOffRequest->quantity);
        $locationId = $item->storage_location_id;

        $item->update([
            'quantity_on_hand' => $remaining,
            'status' => $remaining <= 0 ? 'written_off' : 'damaged',
        ]);

        if ($remaining <= 0 && $locationId) {
            StorageLocation::where('id', $locationId)->update(['is_occupied' => false, 'current_inventory_item_id' => null]);
            if ($item->storage_zone_id) {
                StorageZone::where('id', $item->storage_zone_id)->decrement('current_occupancy');
            }
        }

        $this->movement($item, 'write_off', $locationId, null, $writeOffRequest->quantity, $writeOffRequest->reason);
        $writeOffRequest->update(['status' => 'processed', 'processed_at' => now()]);

        return back()->with('success', 'Write-off processed and stock updated.');
    }

    private function stats(?Warehouse $warehouse): array
    {
        $inventory = InventoryItem::where('tenant_id', $this->tenantId());
        if ($warehouse) {
            $inventory->where('warehouse_id', $warehouse->id);
        }

        return [
            'warehouses' => $this->warehouses()->count(),
            'zones' => $warehouse ? $warehouse->zones()->count() : 0,
            'locations' => $warehouse ? $warehouse->locations()->count() : 0,
            'occupied' => $warehouse ? $warehouse->locations()->where('is_occupied', true)->count() : 0,
            'items' => (clone $inventory)->count(),
            'expiring' => (clone $inventory)->whereNotNull('expiry_date')->whereDate('expiry_date', '<=', now()->addDays(30))->count(),
            'damaged' => (clone $inventory)->where('status', 'damaged')->count(),
            'pending_write_offs' => $warehouse ? $warehouse->writeOffRequests()->where('status', 'pending')->count() : 0,
        ];
    }

    private function movement(InventoryItem $item, string $type, ?string $from, ?string $to, float $quantity, ?string $reason): void
    {
        InventoryMovement::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'inventory_item_id' => $item->id,
            'movement_type' => $type,
            'from_location_id' => $from,
            'to_location_id' => $to,
            'quantity' => $quantity,
            'reason' => $reason,
            'performed_by' => auth()->id(),
        ]);
    }

    private function nextSku(Warehouse $warehouse): string
    {
        return 'WH-'.TenantReference::code($warehouse->tenant_id).'-'.str_pad((string) ($warehouse->inventoryItems()->count() + 1), 5, '0', STR_PAD_LEFT);
    }

    private function nextCycleCountNumber(): string
    {
        return TenantReference::make('CC', CycleCount::where('tenant_id', $this->tenantId())->whereDate('created_at', now()->toDateString())->count() + 1, $this->tenantId());
    }

    private function writeOffThreshold(): float
    {
        $settings = Tenant::where('id', $this->tenantId())->value('settings') ?: [];
        if (is_string($settings)) {
            $settings = json_decode($settings, true) ?: [];
        }

        return (float) data_get($settings, 'warehouse.write_off_owner_threshold', 1000000);
    }

    private function warehouses()
    {
        return Warehouse::where('tenant_id', $this->tenantId());
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureWarehouse(Warehouse $warehouse): void
    {
        abort_unless($warehouse->tenant_id === $this->tenantId(), 404);
    }

    private function ensureInventory(InventoryItem $inventoryItem): void
    {
        abort_unless($inventoryItem->tenant_id === $this->tenantId(), 404);
    }

    private function ensureCycleCount(CycleCount $cycleCount): void
    {
        abort_unless($cycleCount->tenant_id === $this->tenantId(), 404);
    }

    private function ensureWriteOff(InventoryWriteOffRequest $writeOffRequest): void
    {
        abort_unless($writeOffRequest->tenant_id === $this->tenantId(), 404);
    }
}
