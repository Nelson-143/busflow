<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Consignment;
use App\Models\ParcelManifest;
use App\Models\ShipmentOrder;
use App\Models\Trip;
use App\Models\Waybill;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OperationsController extends Controller
{
    public function shipments(Request $request): View
    {
        $tenantId = $this->tenantId();

        return view('company.owner.operations.shipments', [
            'enterpriseShipments' => ShipmentOrder::where('tenant_id', $tenantId)
                ->with(['customer', 'trips', 'manifests'])
                ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                    $query->where('order_number', 'like', '%'.$request->search.'%')
                        ->orWhere('origin_location', 'like', '%'.$request->search.'%')
                        ->orWhere('destination_location', 'like', '%'.$request->search.'%')
                        ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$request->search.'%'));
                }))
                ->latest()
                ->paginate(10, ['*'], 'enterprise_page')
                ->withQueryString(),
            'individualWaybills' => Waybill::where('tenant_id', $tenantId)
                ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                    $query->where('tracking_number', 'like', '%'.$request->search.'%')
                        ->orWhere('shipper_name', 'like', '%'.$request->search.'%')
                        ->orWhere('consignee_name', 'like', '%'.$request->search.'%')
                        ->orWhere('destination_location', 'like', '%'.$request->search.'%');
                }))
                ->latest()
                ->paginate(10, ['*'], 'individual_page')
                ->withQueryString(),
            'stats' => [
                'pending_enterprise' => ShipmentOrder::where('tenant_id', $tenantId)->whereDoesntHave('trips')->count(),
                'ready_individual' => Waybill::where('tenant_id', $tenantId)->where('status', 'received')->count(),
                'manifested_individual' => Waybill::where('tenant_id', $tenantId)->where('status', 'manifested')->count(),
                'active_consignments' => Consignment::where('tenant_id', $tenantId)->whereNotIn('status', ['delivered', 'cancelled'])->count(),
            ],
        ]);
    }

    public function trips(Request $request): View
    {
        $tenantId = $this->tenantId();

        return view('company.owner.operations.trips', [
            'trips' => Trip::where('tenant_id', $tenantId)
                ->with([
                    'vehicle',
                    'driver',
                    'shipmentOrder.customer',
                    'manifests',
                ])
                ->withCount([
                    'consignments',
                    'consignments as enterprise_consignments_count' => fn ($query) => $query->where('cargo_owner_type', 'enterprise'),
                    'consignments as individual_consignments_count' => fn ($query) => $query->where('cargo_owner_type', 'individual'),
                ])
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
                ->when($request->cargo_type === 'enterprise', fn ($query) => $query
                    ->whereHas('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'enterprise'))
                    ->whereDoesntHave('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'individual')))
                ->when($request->cargo_type === 'individual', fn ($query) => $query
                    ->whereHas('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'individual'))
                    ->whereDoesntHave('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'enterprise')))
                ->when($request->cargo_type === 'mixed', fn ($query) => $query
                    ->whereHas('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'enterprise'))
                    ->whereHas('consignments', fn ($consignment) => $consignment->where('cargo_owner_type', 'individual')))
                ->when($request->cargo_type === 'reposition', fn ($query) => $query->where('trip_type', 'reposition'))
                ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                    $query->where('trip_number', 'like', '%'.$request->search.'%')
                        ->orWhere('origin_location', 'like', '%'.$request->search.'%')
                        ->orWhere('destination_location', 'like', '%'.$request->search.'%')
                        ->orWhereHas('vehicle', fn ($vehicle) => $vehicle->where('registration_number', 'like', '%'.$request->search.'%'))
                        ->orWhereHas('driver', fn ($driver) => $driver->where('name', 'like', '%'.$request->search.'%'));
                }))
                ->latest()
                ->paginate(15)
                ->withQueryString(),
            'statusOptions' => ['planned', 'in_transit', 'arrived', 'delivered', 'completed', 'incident', 'cancelled'],
        ]);
    }

    public function tracking(): View
    {
        $tenantId = $this->tenantId();

        return view('company.owner.operations.tracking', [
            'activeTrips' => Trip::where('tenant_id', $tenantId)
                ->with([
                    'vehicle',
                    'driver',
                    'stops',
                    'consignments.enterprise',
                    'consignments.waybill',
                    'consignments.pickupStop',
                    'consignments.dropoffStop',
                ])
                ->whereNotIn('status', ['delivered', 'completed', 'cancelled'])
                ->latest()
                ->get(),
            'pendingManifests' => ParcelManifest::where('tenant_id', $tenantId)
                ->with([
                    'shipmentOrders.customer',
                    'shipmentOrders.consignments.pickupStop',
                    'shipmentOrders.consignments.dropoffStop',
                    'waybills.consignment.pickupStop',
                    'waybills.consignment.dropoffStop',
                ])
                ->withCount(['waybills', 'shipmentOrders'])
                ->whereIn('status', ['open', 'loading', 'closed'])
                ->latest()
                ->limit(12)
                ->get(),
            'unassignedEnterprise' => ShipmentOrder::where('tenant_id', $tenantId)
                ->whereDoesntHave('trips')
                ->with([
                    'customer',
                    'consignments.pickupStop',
                    'consignments.dropoffStop',
                ])
                ->latest()
                ->limit(12)
                ->get(),
            'readyWaybills' => Waybill::where('tenant_id', $tenantId)
                ->whereIn('status', ['received', 'manifested'])
                ->with([
                    'consignment.pickupStop',
                    'consignment.dropoffStop',
                ])
                ->latest()
                ->limit(12)
                ->get(),
        ]);
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);

        return auth()->user()->tenant_id;
    }
}
