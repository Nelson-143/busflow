<?php

namespace App\Http\Controllers\Company\Dispatcher;

use App\Http\Controllers\Controller;
use App\Models\Consignment;
use App\Models\Customer;
use App\Models\CustomerProfile;
use App\Models\Driver;
use App\Models\DriverSosAlert;
use App\Models\DriverVehicleAssignment;
use App\Models\Expense;
use App\Models\Invoice;
use App\Models\MaintenanceLog;
use App\Models\ParcelManifest;
use App\Models\ShipmentOrder;
use App\Models\ShipmentOrderStatusHistory;
use App\Models\Trip;
use App\Models\TripExceptionReport;
use App\Models\TripStatusHistory;
use App\Models\TripStop;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WaybillStatusHistory;
use App\Models\WorkshopRequest;
use App\Support\ApprovalFlow;
use App\Support\TenantReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DispatcherController extends Controller
{
    private const EXPENSE_APPROVAL_LIMIT = 200000;

    public function dashboard(): View
    {
        $tenantId = $this->tenantId();
        $activeTrips = $this->tripsBase()->active()->latest()->limit(8)->get();
        $pendingShipments = $this->shipmentsBase()
            ->whereDoesntHave('trips')
            ->with('customer')
            ->latest()
            ->limit(6)
            ->get();
        $pendingManifests = $this->manifestsBase()->where('status', 'closed')->whereNull('trip_id')->withCount('waybills')->latest()->limit(5)->get();

        return view('company.dispatcher.dashboard', [
            'activeTrips' => $activeTrips,
            'pendingShipments' => $pendingShipments,
            'pendingManifests' => $pendingManifests,
            'stats' => [
                'active_trips' => $this->tripsBase()->active()->count(),
                'pending_expenses' => Expense::where('tenant_id', $tenantId)->pending()->count(),
                'pending_bookings' => $this->shipmentsBase()->whereDoesntHave('trips')->count(),
                'available_trucks' => $this->availableVehicles()->count(),
                'pending_manifests' => $this->manifestsBase()->where('status', 'closed')->whereNull('trip_id')->count(),
            ],
            'alerts' => [
                'delayed' => $this->tripsBase()->delayed()->count(),
                'border' => $this->tripsBase()->where('status', 'incident')->count(),
                'maintenance' => $this->maintenanceVehicles()->count(),
                'sos' => DriverSosAlert::where('tenant_id', $tenantId)->where('status', 'open')->count(),
                'incidents' => TripExceptionReport::where('tenant_id', $tenantId)->where('status', 'open')->count(),
            ],
        ]);
    }

    public function shipments(Request $request): View
    {
        $shipments = $this->shipmentsBase()
            ->with(['customer', 'trips.vehicle', 'trips.driver'])
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('order_number', 'like', '%'.$request->search.'%')
                    ->orWhere('origin_location', 'like', '%'.$request->search.'%')
                    ->orWhere('destination_location', 'like', '%'.$request->search.'%')
                    ->orWhereHas('customer', fn ($customer) => $customer->where('name', 'like', '%'.$request->search.'%'));
            }))
            ->when($request->status === 'pending', fn ($query) => $query->whereDoesntHave('trips'))
            ->when($request->status === 'assigned', fn ($query) => $query->whereHas('trips'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('company.dispatcher.shipments.index', compact('shipments'));
    }

    public function createShipment(): View
    {
        return view('company.dispatcher.shipments.create', [
            'customers' => $this->customerOptions(),
            'routeOptions' => $this->routeOptions(),
            'defaultTaxRate' => $this->defaultTaxRate(),
            'goodsTypeOptions' => $this->goodsTypeOptions(),
            'loadTypeOptions' => $this->loadTypeOptions(),
        ]);
    }

    public function storeShipment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'customer_id' => ['nullable', 'string'],
            'new_customer_name' => ['nullable', 'string', 'max:255'],
            'new_customer_type' => ['nullable', Rule::in(['company', 'individual'])],
            'new_customer_phone' => ['nullable', 'string', 'max:50'],
            'new_customer_email' => ['nullable', 'email', 'max:255'],
            'new_customer_address' => ['nullable', 'string'],
            'new_customer_tax_id' => ['nullable', 'string', 'max:100'],
            'new_customer_portal_access' => ['nullable', 'boolean'],
            'origin_location' => ['required', 'string'],
            'destination_location' => ['required', 'string'],
            'cargo_type' => ['required', 'string', 'max:100'],
            'custom_cargo_type' => ['nullable', 'required_if:cargo_type,other', 'string', 'max:100'],
            'cargo_description' => ['nullable', 'string'],
            'measurement_quantity' => ['nullable', 'numeric', 'min:0'],
            'measurement_unit' => ['nullable', Rule::in(['kg', 'tons', 'liters', 'cbm', 'pallets', 'pieces'])],
            'weight_kg' => ['nullable', 'numeric', 'min:0'],
            'volume_cbm' => ['nullable', 'numeric', 'min:0'],
            'container_type' => ['nullable', 'string', 'max:100'],
            'custom_container_type' => ['nullable', 'required_if:container_type,other', 'string', 'max:100'],
            'requested_pickup_date' => ['nullable', 'date'],
            'requested_delivery_date' => ['nullable', 'date', 'after_or_equal:requested_pickup_date'],
            'priority' => ['required', Rule::in(['normal', 'urgent', 'express'])],
            'quoted_amount' => ['nullable', 'numeric', 'min:0'],
            'transport_rate' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'charges' => ['nullable', 'array'],
            'charges.*.label' => ['nullable', 'string', 'max:120'],
            'charges.*.amount' => ['nullable', 'numeric', 'min:0'],
            'quote_expires_at' => ['nullable', 'date', 'after:today'],
            'quote_notes' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        $shipment = DB::transaction(function () use ($data) {
            $customer = $this->resolveShipmentCustomer($data);
            abort_if($customer?->is_credit_on_hold, 422, 'This customer is on credit hold. Ask the owner/accountant to release the hold before dispatch.');

            $this->applyCustomShipmentLabels($data);
            $this->normalizeShipmentMeasurement($data);
            $quote = $this->normalizeQuoteData($data);
            $data['customer_id'] = $customer->id;
            unset(
                $data['new_customer_name'],
                $data['new_customer_type'],
                $data['new_customer_phone'],
                $data['new_customer_email'],
                $data['new_customer_address'],
                $data['new_customer_tax_id'],
                $data['new_customer_portal_access'],
                $data['custom_cargo_type'],
                $data['custom_container_type'],
                $data['transport_rate'],
                $data['tax_rate'],
                $data['quoted_amount'],
                $data['charges']
            );

            $shipment = ShipmentOrder::create($data + [
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'order_number' => $this->nextOrderNumber(),
                'currency' => $this->tenantCurrency(),
                'payment_status' => 'pending',
                'quote_status' => 'pending',
                'quoted_amount' => $quote['total'] > 0 ? $quote['total'] : null,
                'quote_breakdown' => $quote['total'] > 0 ? $quote['breakdown'] : null,
                'quote_sent_at' => $quote['total'] > 0 ? now() : null,
                'created_by' => auth()->id(),
            ]);
            $this->shipmentHistory($shipment, 'booking_created', $quote['total'] > 0 ? 'Dispatcher created the booking with pending customer pricing.' : 'Dispatcher created the booking for pricing.');

            return $shipment;
        });

        return redirect()->route('dispatcher.shipments.show', $shipment)->with('success', 'Booking created and pending customer acceptance.');
    }

    public function showShipment(ShipmentOrder $shipment): View
    {
        $this->ensureShipment($shipment);
        $shipment->load(['customer.profile', 'trips.vehicle', 'trips.driver', 'invoices', 'statusHistory' => fn ($query) => $query->latest()]);

        return view('company.dispatcher.shipments.show', [
            'shipment' => $shipment,
            'vehicles' => $this->availableVehicles($shipment->origin_location)->get(),
            'drivers' => $this->availableDrivers()->get(),
            'plannedRouteDistance' => $this->routeDistanceFor($shipment->origin_location, $shipment->destination_location),
            'defaultTaxRate' => $this->defaultTaxRate(),
        ]);
    }

    public function sendQuote(Request $request, ShipmentOrder $shipment): RedirectResponse
    {
        $this->ensureShipment($shipment);
        $data = $request->validate([
            'quoted_amount' => ['required', 'numeric', 'min:1'],
            'transport_rate' => ['nullable', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'charges' => ['nullable', 'array'],
            'charges.*.label' => ['nullable', 'string', 'max:120'],
            'charges.*.amount' => ['nullable', 'numeric', 'min:0'],
            'quote_expires_at' => ['nullable', 'date', 'after:today'],
            'quote_notes' => ['nullable', 'string'],
        ]);

        $quote = $this->normalizeQuoteData($data);

        $shipment->update([
            'quoted_amount' => $quote['total'],
            'final_amount' => null,
            'quote_status' => 'pending',
            'quote_sent_at' => now(),
            'quote_expires_at' => $data['quote_expires_at'] ?? null,
            'quote_notes' => $data['quote_notes'] ?? null,
            'quote_breakdown' => $quote['breakdown'],
        ]);
        $this->shipmentHistory($shipment, 'quote_prepared', 'Quotation/proforma prepared and pending customer acceptance.');

        return back()->with('success', 'Pricing saved. Print or share the quotation/proforma, then mark the booking accepted or declined.');
    }

    public function acceptQuote(ShipmentOrder $shipment): RedirectResponse
    {
        $this->ensureShipment($shipment);
        abort_unless(in_array($shipment->quote_status, ['pending', 'quoted'], true) && $shipment->quoted_amount, 422, 'There is no pending quote to accept.');
        abort_if($shipment->quote_expires_at && $shipment->quote_expires_at->isPast(), 422, 'This quote has expired. Send an updated quote first.');

        $invoice = DB::transaction(function () use ($shipment) {
            $shipment->update([
                'quote_status' => 'accepted',
                'final_amount' => $shipment->quoted_amount,
                'quote_accepted_at' => now(),
            ]);

            $this->shipmentHistory($shipment, 'quote_accepted', 'Quote accepted by company staff.');

            return $this->createInvoiceFromAcceptedShipment($shipment);
        });

        return redirect()->route('finance.invoices.show', $invoice)->with('success', 'Quote accepted and invoice created.');
    }

    public function declineQuote(Request $request, ShipmentOrder $shipment): RedirectResponse
    {
        $this->ensureShipment($shipment);
        abort_unless(in_array($shipment->quote_status, ['pending', 'quoted'], true), 422, 'Only pending bookings can be declined.');

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $shipment->update([
            'quote_status' => 'rejected',
            'quote_rejected_at' => now(),
            'quote_notes' => trim(($shipment->quote_notes ? $shipment->quote_notes."\n" : '').'Declined: '.($data['reason'] ?? 'No reason provided.')),
        ]);

        $this->shipmentHistory($shipment, 'quote_declined', $data['reason'] ?? 'Booking declined by customer.');

        return back()->with('success', 'Booking marked as declined. No invoice was created.');
    }

    public function printQuote(ShipmentOrder $shipment, string $document): View
    {
        $this->ensureShipment($shipment);
        abort_unless(in_array($document, ['quotation', 'proforma'], true), 404);
        $shipment->load('customer');

        return view('company.dispatcher.shipments.quote-print', [
            'shipment' => $shipment,
            'document' => $document,
            'print' => $this->printSettings(),
        ]);
    }

    public function assignTrip(Request $request, ShipmentOrder $shipment): RedirectResponse
    {
        $this->ensureShipment($shipment);
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'planned_departure' => ['required', 'date'],
            'planned_arrival' => ['nullable', 'date', 'after_or_equal:planned_departure'],
            'route_distance_km' => ['nullable', 'numeric', 'min:0'],
            'trip_type' => ['required', Rule::in(['primary', 'transshipment', 'last_mile', 'return_empty', 'reposition'])],
            'notes' => ['nullable', 'string'],
        ]);

        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);
        abort_if($shipment->quoted_amount && $shipment->quote_status !== 'accepted', 422, 'This priced booking must be accepted before trip assignment.');
        abort_unless($this->vehicleCanDispatch($vehicle), 422, 'Selected vehicle is not dispatch-ready.');
        $this->ensureVehicleCanStartFrom($vehicle, $shipment->origin_location);
        abort_unless($this->driverCanDispatch($driver), 422, 'Selected driver is not dispatch-ready.');

        $routeDistanceKm = filled($data['route_distance_km'] ?? null)
            ? (float) $data['route_distance_km']
            : $this->routeDistanceFor($shipment->origin_location, $shipment->destination_location);

        $trip = DB::transaction(function () use ($shipment, $vehicle, $driver, $data, $routeDistanceKm) {
            $trip = Trip::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'shipment_order_id' => $shipment->id,
                'trip_number' => $this->nextTripNumber(),
                'trip_sequence' => max(1, $shipment->trips()->count() + 1),
                'trip_type' => $data['trip_type'],
                'load_type' => 'ftl',
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'dispatcher_id' => auth()->id(),
                'origin_location' => $shipment->origin_location,
                'origin_lat' => $shipment->origin_lat,
                'origin_lng' => $shipment->origin_lng,
                'destination_location' => $shipment->destination_location,
                'destination_lat' => $shipment->destination_lat,
                'destination_lng' => $shipment->destination_lng,
                'planned_departure' => $data['planned_departure'],
                'planned_arrival' => $data['planned_arrival'] ?? $shipment->requested_delivery_date,
                'starting_odometer' => $vehicle->current_odometer_km,
                'route_distance_km' => $routeDistanceKm,
                'status' => 'planned',
                'created_by' => auth()->id(),
            ]);

            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_id' => $trip->id,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);
            $vehicle->update([
                'status' => 'in_use',
                'current_location' => $trip->origin_location,
                'available_from' => $data['planned_departure'],
                'location_source' => 'trip_assigned',
            ]);
            $driver->update(['availability_status' => 'assigned']);
            $this->ensureDefaultTripStops($trip);
            $this->syncEnterpriseConsignment($shipment, $trip);
            $this->tripHistory($trip, 'planned', $data['notes'] ?? 'Trip assigned by dispatcher.');
            $this->shipmentHistory($shipment, 'assigned', 'Trip '.$trip->trip_number.' assigned.');

            return $trip;
        });

        return redirect()->route('dispatcher.trips.show', $trip)->with('success', 'Trip assigned and added to the dispatcher board.');
    }

    public function trips(Request $request): View
    {
        $trips = $this->tripsBase()
            ->with([
                'shipmentOrder.customer',
                'vehicle',
                'driver',
            ])
            ->withCount('consignments')
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('company.dispatcher.trips.index', compact('trips'));
    }

    public function createRepositionTrip(): View
    {
        return view('company.dispatcher.trips.reposition-create', [
            'vehicles' => $this->availableVehicles()->orderBy('current_location')->orderBy('registration_number')->get(),
            'drivers' => $this->availableDrivers()->get(),
            'locationOptions' => $this->tripLocationOptions(),
        ]);
    }

    public function storeRepositionTrip(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'origin_location' => ['nullable', 'string', 'max:255'],
            'destination_location' => ['required', 'string', 'max:255'],
            'planned_departure' => ['required', 'date'],
            'planned_arrival' => ['nullable', 'date', 'after_or_equal:planned_departure'],
            'route_distance_km' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);
        $origin = trim((string) ($vehicle->current_location ?: $data['origin_location'] ?? ''));

        abort_unless($this->vehicleCanDispatch($vehicle), 422, 'Selected vehicle is not dispatch-ready.');
        abort_unless($this->driverCanDispatch($driver), 422, 'Selected driver is not dispatch-ready.');
        $this->ensureVehicleCanStartFrom($vehicle, $origin);

        $trip = DB::transaction(function () use ($vehicle, $driver, $data, $origin) {
            $trip = Trip::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'shipment_order_id' => null,
                'trip_number' => $this->nextTripNumber(),
                'trip_sequence' => 1,
                'trip_type' => 'reposition',
                'load_type' => 'ftl',
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'dispatcher_id' => auth()->id(),
                'origin_location' => $origin,
                'destination_location' => trim($data['destination_location']),
                'planned_departure' => $data['planned_departure'],
                'planned_arrival' => $data['planned_arrival'] ?? null,
                'starting_odometer' => $vehicle->current_odometer_km,
                'route_distance_km' => $data['route_distance_km'] ?? null,
                'status' => 'planned',
                'created_by' => auth()->id(),
            ]);

            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_id' => $trip->id,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);

            $vehicle->update([
                'status' => 'in_use',
                'current_location' => $origin,
                'available_from' => $data['planned_departure'],
                'location_source' => 'reposition_assigned',
            ]);
            $driver->update(['availability_status' => 'assigned']);
            $this->ensureDefaultTripStops($trip);
            $this->tripHistory($trip, 'planned', $data['notes'] ?? 'Reposition trip created to move the empty truck.');

            return $trip;
        });

        return redirect()->route('dispatcher.trips.show', $trip)->with('success', 'Reposition trip created. Expenses can now be logged against this empty move.');
    }

    public function showTrip(Trip $trip): View
    {
        $this->ensureTrip($trip);
        $this->ensureDefaultTripStops($trip);
        $consignmentRelations = ['enterprise', 'shipmentOrder.customer', 'waybill', 'pickupStop', 'dropoffStop'];

        $trip->load([
            'shipmentOrder.customer',
            'vehicle',
            'driver',
            'statusHistory.changedByUser',
            'expenses',
            'manifests.waybills',
            'waybills',
            'stops.dropoffConsignments' => fn ($query) => $query->with($consignmentRelations),
            'consignments' => fn ($query) => $query->with($consignmentRelations),
            'sosAlerts',
            'exceptionReports',
            'preTripInspection',
            'proofOfDelivery',
            'gpsLogs' => fn ($query) => $query->latest('recorded_at')->limit(12),
        ]);
        $trip->consignments->loadMissing($consignmentRelations);
        $trip->stops->each(fn ($stop) => $stop->dropoffConsignments->loadMissing($consignmentRelations));

        return view('company.dispatcher.trips.show', [
            'trip' => $trip,
            'vehicles' => $this->availableVehicles($trip->origin_location)->get(),
            'drivers' => $this->availableDrivers()->get(),
            'statuses' => ['planned', 'in_transit', 'arrived', 'delivered', 'completed', 'incident', 'cancelled'],
        ]);
    }

    public function storeTripStop(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_if(in_array($trip->status, ['delivered', 'completed', 'cancelled'], true), 422, 'Completed trips cannot have new stops added.');

        $data = $request->validate([
            'location' => ['required', 'string', 'max:255'],
            'planned_arrival_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string'],
        ]);

        $this->ensureDefaultTripStops($trip);

        DB::transaction(function () use ($trip, $data) {
            $finalOrder = (int) $trip->stops()->max('stop_order');
            $insertOrder = max(2, $finalOrder);

            $trip->stops()
                ->where('stop_order', '>=', $insertOrder)
                ->orderByDesc('stop_order')
                ->get()
                ->each(fn (TripStop $stop) => $stop->update(['stop_order' => $stop->stop_order + 1]));

            $stop = TripStop::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'stop_order' => $insertOrder,
                'location' => $data['location'],
                'stop_type' => 'dropoff',
                'status' => 'pending',
                'planned_arrival_at' => $data['planned_arrival_at'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            $this->assignMatchingConsignmentsToStop($trip, $stop);
            $this->tripHistory($trip, $trip->status, 'Route stop added: '.$stop->location.'.');
        });

        return back()->with('success', 'Route stop added. Matching consignments were linked to that stop where possible.');
    }

    public function updateTripStopStatus(Request $request, Trip $trip, TripStop $stop): RedirectResponse
    {
        $this->ensureTrip($trip);
        $this->ensureTripStop($trip, $stop);
        abort_if(in_array($trip->status, ['completed', 'cancelled'], true), 422, 'Closed trips cannot have route stops changed directly. Use trip refinement for record corrections.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['arrived', 'completed', 'skipped'])],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($trip, $stop, $data) {
            $this->applyTripStopStatus($trip, $stop, $data['status'], $data['notes'] ?? null, 'dispatcher');
        });

        return back()->with('success', 'Route stop updated.');
    }

    public function updateTripStatus(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        $data = $request->validate([
            'status' => ['required', Rule::in(['planned', 'in_transit', 'arrived', 'delivered', 'completed', 'incident', 'cancelled'])],
            'current_location_lat' => ['nullable', 'numeric'],
            'current_location_lng' => ['nullable', 'numeric'],
            'ending_odometer' => ['nullable', 'numeric', 'min:0'],
            'fuel_consumed_liters' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($trip, $data) {
            $updates = [
                'status' => $data['status'],
                'current_location_lat' => $data['current_location_lat'] ?? $trip->current_location_lat,
                'current_location_lng' => $data['current_location_lng'] ?? $trip->current_location_lng,
            ];
            if (filled($data['current_location_lat'] ?? null) && filled($data['current_location_lng'] ?? null)) {
                $updates['last_gps_update_at'] = now();
            }
            if ($data['status'] === 'in_transit' && !$trip->actual_departure) {
                $updates['actual_departure'] = now();
            }
            if (in_array($data['status'], ['arrived', 'delivered', 'completed', 'cancelled'], true)) {
                $updates['actual_arrival'] = $trip->actual_arrival ?: now();
            }
            if (in_array($data['status'], ['delivered', 'completed', 'cancelled'], true)) {
                $updates['ending_odometer'] = $data['ending_odometer'] ?? $trip->ending_odometer;
                $updates['fuel_consumed_liters'] = $data['fuel_consumed_liters'] ?? $trip->fuel_consumed_liters;
            }
            if (!empty($updates['ending_odometer']) && $trip->starting_odometer !== null) {
                $updates['actual_distance_km'] = max(0, (float) $updates['ending_odometer'] - (float) $trip->starting_odometer);
            }
            $trip->update($updates);
            if (in_array($data['status'], ['arrived', 'delivered'], true)) {
                $trip->vehicle?->update([
                    'current_location' => $trip->destination_location,
                    'available_from' => now(),
                    'location_source' => 'dispatcher_'.$data['status'],
                ]);
            }
            $this->tripHistory($trip, $data['status'], $data['notes'] ?? 'Status updated by dispatcher.');

            if ($data['status'] === 'incident') {
                $trip->vehicle?->update([
                    'status' => 'maintenance',
                    'maintenance_lockout' => true,
                    'maintenance_lockout_reason' => $data['notes'] ?? 'Incident reported by dispatcher.',
                ]);
                MaintenanceLog::create([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'vehicle_id' => $trip->vehicle_id,
                    'service_type' => 'emergency_repair',
                    'priority' => 'critical',
                    'status' => 'scheduled',
                    'scheduled_at' => now(),
                    'work_requested' => $data['notes'] ?? 'Emergency incident response required.',
                    'created_by' => auth()->id(),
                ]);
            }

            if (in_array($data['status'], ['completed', 'cancelled'], true)) {
                $this->closeRemainingTripStops($trip, $data['status'] === 'cancelled' ? 'skipped' : 'completed');

                $trip->vehicle?->update([
                    'status' => $trip->vehicle->maintenance_lockout ? 'maintenance' : 'available',
                    'current_odometer_km' => $updates['ending_odometer'] ?? $trip->vehicle->current_odometer_km,
                    'current_location' => $trip->destination_location,
                    'available_from' => now(),
                    'location_source' => 'trip_'.$data['status'],
                ]);
                $trip->driver?->update(['availability_status' => 'available']);
                DriverVehicleAssignment::where('trip_id', $trip->id)->whereNull('unassigned_at')->update([
                    'unassigned_at' => now(),
                    'unassigned_by' => auth()->id(),
                    'unassigned_reason' => 'Trip '.$data['status'].'.',
                ]);
            }
        });

        return back()->with('success', 'Trip status updated.');
    }

    public function rescheduleTrip(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_if(in_array($trip->status, ['delivered', 'completed', 'cancelled'], true), 422, 'Closed trips cannot be rescheduled.');

        $data = $request->validate([
            'planned_departure' => ['required', 'date'],
            'planned_arrival' => ['nullable', 'date', 'after_or_equal:planned_departure'],
            'notes' => ['required', 'string'],
        ]);

        $trip->update([
            'planned_departure' => $data['planned_departure'],
            'planned_arrival' => $data['planned_arrival'] ?? null,
        ]);

        $this->tripHistory($trip, $trip->status, 'Trip rescheduled: '.$data['notes']);

        return back()->with('success', 'Trip schedule updated.');
    }

    public function manifests(Request $request): View
    {
        return view('company.dispatcher.manifests.index', [
            'manifests' => $this->manifestsBase()
                ->with(['trip', 'driver', 'vehicle', 'shipmentOrders.customer'])
                ->withCount(['waybills', 'shipmentOrders'])
                ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'vehicles' => $this->availableVehicles()->get(),
            'drivers' => $this->availableDrivers()->get(),
            'pendingEnterpriseShipments' => $this->shipmentsBase()
                ->whereDoesntHave('trips')
                ->whereDoesntHave('manifests', fn ($query) => $query->whereIn('parcel_manifests.status', ['open', 'loading', 'closed']))
                ->with('customer')
                ->latest()
                ->limit(50)
                ->get(),
        ]);
    }

    public function attachManifestShipment(Request $request, ParcelManifest $manifest): RedirectResponse
    {
        $this->ensureManifest($manifest);
        abort_if(in_array($manifest->status, ['dispatched', 'cancelled'], true), 422, 'Dispatched or cancelled manifests cannot be changed.');

        $data = $request->validate([
            'shipment_order_id' => [
                'required',
                Rule::exists('shipment_orders', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())),
            ],
        ]);

        $shipment = $this->shipmentsBase()
            ->whereDoesntHave('trips')
            ->where('id', $data['shipment_order_id'])
            ->firstOrFail();
        abort_unless(
            $this->sameRouteDirection($manifest->origin_location, $shipment->origin_location)
            && $this->sameRouteDirection($manifest->destination_location, $shipment->destination_location),
            422,
            'Route mismatch. This manifest is '.$manifest->origin_location.' to '.$manifest->destination_location.', but the shipment is '.$shipment->origin_location.' to '.$shipment->destination_location.'.'
        );

        DB::transaction(function () use ($manifest, $shipment) {
            $manifest->shipmentOrders()->syncWithoutDetaching([
                $shipment->id => [
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'attached_at' => now(),
                    'attached_by' => auth()->id(),
                ],
            ]);

            if ($manifest->status === 'open') {
                $manifest->update(['status' => 'loading']);
            }

            $this->shipmentHistory($shipment, 'manifested', 'Added to mixed manifest '.$manifest->manifest_number.'.');
        });

        return back()->with('success', 'Enterprise shipment added to manifest.');
    }

    public function dispatchManifest(Request $request, ParcelManifest $manifest): RedirectResponse
    {
        $this->ensureManifest($manifest);
        abort_unless($manifest->can_dispatch, 422, 'Only closed manifests without a trip can be dispatched.');
        $manifest->load(['waybills', 'shipmentOrders']);
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'planned_departure' => ['required', 'date'],
            'planned_arrival' => ['nullable', 'date', 'after_or_equal:planned_departure'],
            'route_distance_km' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);
        abort_unless($this->vehicleCanDispatch($vehicle), 422, 'Selected vehicle is not dispatch-ready.');
        $this->ensureVehicleCanStartFrom($vehicle, $manifest->origin_location);
        abort_unless($this->driverCanDispatch($driver), 422, 'Selected driver is not dispatch-ready.');
        abort_unless($this->vehicleAvailableForManifest($vehicle, $manifest), 422, 'Selected truck is already assigned to another active manifest.');
        abort_unless($this->driverAvailableForManifest($driver, $manifest), 422, 'Selected driver is already assigned to another active manifest.');

        $routeDistanceKm = filled($data['route_distance_km'] ?? null)
            ? (float) $data['route_distance_km']
            : $this->routeDistanceFor($manifest->origin_location, $manifest->destination_location);

        $trip = DB::transaction(function () use ($manifest, $vehicle, $driver, $data, $routeDistanceKm) {
            $trip = Trip::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'shipment_order_id' => null,
                'trip_number' => $this->nextTripNumber(),
                'trip_sequence' => 1,
                'trip_type' => 'last_mile',
                'load_type' => 'ltl',
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'dispatcher_id' => auth()->id(),
                'origin_location' => $manifest->origin_location,
                'destination_location' => $manifest->destination_location,
                'planned_departure' => $data['planned_departure'],
                'planned_arrival' => $data['planned_arrival'] ?? null,
                'starting_odometer' => $vehicle->current_odometer_km,
                'route_distance_km' => $routeDistanceKm,
                'status' => 'planned',
                'created_by' => auth()->id(),
            ]);

            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_id' => $trip->id,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);

            $manifest->update([
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'trip_id' => $trip->id,
                'status' => 'dispatched',
            ]);

            $this->ensureDefaultTripStops($trip);

            foreach ($manifest->waybills as $waybill) {
                $fromStatus = $waybill->status;
                $waybill->update(['trip_id' => $trip->id, 'status' => 'dispatched', 'dispatched_at' => now()]);
                $this->syncIndividualConsignment($waybill, $trip);
                WaybillStatusHistory::create([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'waybill_id' => $waybill->id,
                    'from_status' => $fromStatus,
                    'to_status' => 'dispatched',
                    'notes' => 'Manifest '.$manifest->manifest_number.' dispatched on trip '.$trip->trip_number.'.',
                    'changed_by' => auth()->id(),
                ]);
            }

            foreach ($manifest->shipmentOrders as $shipment) {
                $this->syncEnterpriseConsignment($shipment, $trip);
                $this->shipmentHistory($shipment, 'assigned', 'Mixed manifest '.$manifest->manifest_number.' dispatched on trip '.$trip->trip_number.'.');
            }

            $trip->update([
                'load_type' => $trip->consignments()->count() > 1 ? 'ltl' : 'ftl',
            ]);

            $vehicle->update([
                'status' => 'in_use',
                'current_location' => $trip->origin_location,
                'available_from' => $data['planned_departure'],
                'location_source' => 'manifest_trip_assigned',
            ]);
            $driver->update(['availability_status' => 'assigned']);
            $this->tripHistory($trip, 'planned', $data['notes'] ?? 'LTL consignment manifest dispatched to driver.');

            return $trip;
        });

        return redirect()->route('dispatcher.trips.show', $trip)->with('success', 'Manifest dispatched and linked to trip '.$trip->trip_number.'.');
    }

    public function recordException(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        $data = $request->validate([
            'type' => ['required', Rule::in(['accident', 'breakdown', 'theft', 'fire', 'delivery_refusal', 'customer_cancellation', 'permit_issue', 'damage', 'delay', 'other'])],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'description' => ['required', 'string'],
            'location_lat' => ['nullable', 'numeric'],
            'location_lng' => ['nullable', 'numeric'],
            'photos' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($trip, $data) {
            TripExceptionReport::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'trip_id' => $trip->id,
                'type' => $data['type'],
                'severity' => $data['severity'],
                'description' => $data['description'],
                'photos' => filled($data['photos'] ?? null) ? array_map('trim', explode(',', $data['photos'])) : null,
                'location_lat' => $data['location_lat'] ?? $trip->current_location_lat,
                'location_lng' => $data['location_lng'] ?? $trip->current_location_lng,
                'reported_by' => auth()->id(),
            ]);

            $status = match ($data['type']) {
                'accident', 'breakdown', 'theft', 'fire', 'delivery_refusal', 'damage', 'permit_issue', 'delay', 'other' => 'incident',
                'customer_cancellation' => 'cancelled',
                default => $trip->status,
            };

            $trip->update(['status' => $status]);
            if ($status === 'incident') {
                $trip->vehicle?->update(['status' => 'out_of_service', 'maintenance_lockout' => true, 'maintenance_lockout_reason' => $data['description']]);
            }
            $this->tripHistory($trip, $status, 'Exception recorded: '.$data['description']);
        });

        return back()->with('success', 'Trip exception recorded and status updated.');
    }

    public function repairIncident(Request $request, TripExceptionReport $incident): RedirectResponse
    {
        $this->ensureIncident($incident);
        $data = $request->validate([
            'notes' => ['required', 'string'],
            'create_workshop_request' => ['nullable', 'boolean'],
        ]);

        DB::transaction(function () use ($incident, $data) {
            $incident->load('trip.vehicle');
            $trip = $incident->trip;

            $incident->update([
                'status' => 'resolved',
                'resolved_at' => now(),
                'resolution_notes' => 'Repair on site: '.$data['notes'],
            ]);

            $trip?->update(['status' => 'in_transit']);
            if ($trip) {
                $this->tripHistory($trip, 'in_transit', 'Repair on site completed: '.$data['notes']);
            }

            $trip?->vehicle?->update([
                'status' => 'in_use',
                'maintenance_lockout' => false,
                'maintenance_lockout_reason' => null,
            ]);

            if (!empty($data['create_workshop_request']) && $trip?->vehicle_id) {
                $this->createIncidentWorkshopRequest($incident, $data['notes']);
                $trip->vehicle?->update([
                    'status' => 'maintenance',
                    'maintenance_lockout' => true,
                    'maintenance_lockout_reason' => 'Workshop follow-up after incident '.$incident->id,
                ]);
            }
        });

        return back()->with('success', 'Repair on site recorded and the trip can continue.');
    }

    public function transferIncident(Request $request, TripExceptionReport $incident): RedirectResponse
    {
        $this->ensureIncident($incident);
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'notes' => ['required', 'string'],
        ]);

        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);
        abort_unless($this->vehicleCanDispatch($vehicle), 422, 'Selected vehicle is not dispatch-ready.');
        $this->ensureVehicleCanStartFrom($vehicle, $trip->origin_location);
        abort_unless($this->driverCanDispatch($driver), 422, 'Selected driver is not dispatch-ready.');

        DB::transaction(function () use ($incident, $vehicle, $driver, $data) {
            $incident->load('trip.vehicle', 'trip.driver');
            $trip = $incident->trip;
            abort_unless($trip, 422, 'Incident is not linked to a trip.');

            $oldVehicle = $trip->vehicle;
            $oldDriver = $trip->driver;

            DriverVehicleAssignment::where('trip_id', $trip->id)->whereNull('unassigned_at')->update([
                'unassigned_at' => now(),
                'unassigned_by' => auth()->id(),
                'unassigned_reason' => 'Cargo transferred after incident: '.$data['notes'],
            ]);

            $trip->update([
                'vehicle_id' => $vehicle->id,
                'driver_id' => $driver->id,
                'status' => 'in_transit',
            ]);

            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_id' => $trip->id,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);

            $vehicle->update([
                'status' => 'in_use',
                'current_location' => $trip->origin_location,
                'available_from' => $trip->planned_departure,
                'location_source' => 'trip_reassigned',
            ]);
            $driver->update(['availability_status' => 'assigned']);
            $oldDriver?->update(['availability_status' => 'available']);
            $oldVehicle?->update([
                'status' => 'maintenance',
                'maintenance_lockout' => true,
                'maintenance_lockout_reason' => 'Cargo transferred after incident: '.$data['notes'],
            ]);

            $incident->update([
                'status' => 'actioned',
                'resolution_notes' => 'Cargo transferred to '.$vehicle->registration_number.': '.$data['notes'],
            ]);

            $this->createIncidentWorkshopRequest($incident, $data['notes']);
            $this->tripHistory($trip, 'in_transit', 'Cargo transferred from '.$oldVehicle?->registration_number.' to '.$vehicle->registration_number.'. '.$data['notes']);
        });

        return back()->with('success', 'Cargo transferred and the trip continues with the replacement crew.');
    }

    public function terminateIncident(Request $request, TripExceptionReport $incident): RedirectResponse
    {
        $this->ensureIncident($incident);
        $data = $request->validate(['notes' => ['required', 'string']]);

        DB::transaction(function () use ($incident, $data) {
            $incident->load('trip.vehicle', 'trip.driver');
            $trip = $incident->trip;

            $incident->update([
                'status' => 'actioned',
                'resolution_notes' => 'Trip terminated: '.$data['notes'],
            ]);

            if (!$trip) {
                return;
            }

            $trip->update([
                'status' => 'cancelled',
                'actual_arrival' => $trip->actual_arrival ?: now(),
            ]);
            $trip->driver?->update(['availability_status' => 'available']);
            $trip->vehicle?->update([
                'status' => 'maintenance',
                'maintenance_lockout' => true,
                'maintenance_lockout_reason' => 'Trip terminated after incident: '.$data['notes'],
            ]);
            DriverVehicleAssignment::where('trip_id', $trip->id)->whereNull('unassigned_at')->update([
                'unassigned_at' => now(),
                'unassigned_by' => auth()->id(),
                'unassigned_reason' => 'Trip terminated after incident.',
            ]);
            $this->createIncidentWorkshopRequest($incident, $data['notes']);
            $this->tripHistory($trip, 'cancelled', 'Trip terminated after incident: '.$data['notes']);
        });

        return back()->with('success', 'Trip terminated and investigation notes saved.');
    }

    public function acknowledgeSos(DriverSosAlert $alert): RedirectResponse
    {
        $this->ensureSos($alert);
        $alert->update(['status' => 'acknowledged', 'acknowledged_by' => auth()->id(), 'acknowledged_at' => now()]);

        return back()->with('success', 'SOS acknowledged.');
    }

    public function resolveSos(Request $request, DriverSosAlert $alert): RedirectResponse
    {
        $this->ensureSos($alert);
        $data = $request->validate(['resolution_notes' => ['required', 'string']]);
        $alert->update(['status' => 'resolved', 'resolved_by' => auth()->id(), 'resolved_at' => now(), 'resolution_notes' => $data['resolution_notes']]);

        return back()->with('success', 'SOS resolved.');
    }

    public function reassignTrip(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_if(in_array($trip->status, ['delivered', 'completed', 'cancelled'], true), 422, 'Closed trips cannot be reassigned.');
        $data = $request->validate([
            'vehicle_id' => ['required', 'uuid'],
            'driver_id' => ['required', 'uuid'],
            'notes' => ['required', 'string'],
        ]);
        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);
        abort_unless($this->vehicleCanDispatch($vehicle), 422, 'Selected vehicle is not dispatch-ready.');
        abort_unless($this->driverCanDispatch($driver), 422, 'Selected driver is not dispatch-ready.');

        DB::transaction(function () use ($trip, $vehicle, $driver, $data) {
            $trip->vehicle?->update(['status' => 'available']);
            $trip->driver?->update(['availability_status' => 'available']);
            DriverVehicleAssignment::where('trip_id', $trip->id)->whereNull('unassigned_at')->update([
                'unassigned_at' => now(),
                'unassigned_by' => auth()->id(),
                'unassigned_reason' => 'Dispatcher reassignment: '.$data['notes'],
            ]);
            $trip->update(['vehicle_id' => $vehicle->id, 'driver_id' => $driver->id]);
            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id,
                'vehicle_id' => $vehicle->id,
                'trip_id' => $trip->id,
                'assigned_at' => now(),
                'assigned_by' => auth()->id(),
            ]);
            $vehicle->update(['status' => 'in_use']);
            $driver->update(['availability_status' => 'assigned']);
            $this->tripHistory($trip, $trip->status, 'Reassigned by dispatcher: '.$data['notes']);
        });

        return back()->with('success', 'Trip reassigned.');
    }

    public function tracking(): View
    {
        return view('company.dispatcher.tracking', [
            'trips' => $this->tripsBase()->active()
                ->with([
                    'shipmentOrder.customer',
                    'vehicle',
                    'driver',
                    'consignments' => fn ($query) => $query->with(['enterprise', 'shipmentOrder.customer', 'waybill', 'pickupStop', 'dropoffStop']),
                ])
                ->get(),
            'delayed' => $this->tripsBase()->delayed()->with(['vehicle', 'driver'])->get(),
        ]);
    }

    public function expenses(): View
    {
        $expenses = Expense::where('tenant_id', $this->tenantId())
            ->with(['tenant', 'trip.vehicle', 'driver', 'vehicle', 'maintenanceLog', 'workshopRequest', 'createdBy', 'approvedBy'])
            ->latest()
            ->paginate(12);

        return view('company.dispatcher.expenses.index', [
            'expenses' => $expenses,
            'approvalLimit' => self::EXPENSE_APPROVAL_LIMIT,
            'expensePolicy' => $this->expensePolicy(),
            'vehicles' => Vehicle::where('tenant_id', $this->tenantId())->orderBy('registration_number')->get(),
            'trips' => Trip::with(['vehicle', 'driver'])->where('tenant_id', $this->tenantId())->latest()->limit(60)->get(),
            'maintenanceLogs' => MaintenanceLog::with('vehicle')->where('tenant_id', $this->tenantId())->whereIn('status', ['scheduled', 'in_progress'])->latest('scheduled_at')->limit(60)->get(),
            'workshopRequests' => WorkshopRequest::with('vehicle')->where('tenant_id', $this->tenantId())->whereIn('status', ['pending', 'approved', 'purchasing', 'purchased'])->latest()->limit(60)->get(),
            'storeRoute' => route('dispatcher.expenses.store'),
            'createRoute' => route('dispatcher.expenses.create'),
        ]);
    }

    public function approveExpense(Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        abort_if((float) $expense->amount > self::EXPENSE_APPROVAL_LIMIT, 422, 'This expense exceeds the dispatcher approval limit and must be escalated.');
        $this->ensureExpenseReceiptCanApprove($expense);
        abort_unless(ApprovalFlow::canApprove($expense, auth()->user()), 403, 'This expense is waiting for '.$expense->current_approval_step_label.'.');

        $complete = ApprovalFlow::advance($expense, auth()->user());

        if ($complete) {
            $expense->forceFill(['status' => 'approved', 'approved_by' => auth()->id(), 'approved_at' => now()])->save();

            return back()->with('success', 'Expense fully approved.');
        }

        $expense->save();

        return back()->with('success', 'Approval recorded. Next step: '.$expense->fresh()->current_approval_step_label.'.');
    }

    public function rejectExpense(Request $request, Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        $data = $request->validate(['fraud_reason' => ['required', 'string']]);
        $expense->update(['status' => 'rejected', 'fraud_reason' => $data['fraud_reason']]);

        return back()->with('success', 'Expense rejected with a note.');
    }

    public function flagExpense(Request $request, Expense $expense): RedirectResponse
    {
        $expense = $this->expenseForAction($expense);
        $data = $request->validate(['fraud_reason' => ['required', 'string']]);
        $expense->update(['fraud_flag' => true, 'fraud_reason' => $data['fraud_reason']]);

        return back()->with('success', 'Expense flagged for owner review.');
    }

    public function maintenance(): View
    {
        return view('company.dispatcher.maintenance.index', [
            'logs' => MaintenanceLog::where('tenant_id', $this->tenantId())->with(['vehicle', 'mechanic'])->latest('scheduled_at')->paginate(12),
            'vehicles' => Vehicle::where('tenant_id', $this->tenantId())->where('status', '!=', 'retired')->orderBy('registration_number')->get(),
            'mechanics' => User::where('tenant_id', $this->tenantId())->where('role', 'mechanic')->where('is_active', true)->orderBy('name')->get(),
            'alerts' => $this->maintenanceVehicles()->get(),
        ]);
    }

    public function scheduleMaintenance(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'mechanic_id' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('role', 'mechanic'))],
            'service_type' => ['required', Rule::in(['service_a', 'service_b', 'tire_rotation', 'brake_inspection', 'inspection', 'repair', 'emergency_repair'])],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'scheduled_at' => ['required', 'date'],
            'work_requested' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
        ]);
        $log = MaintenanceLog::create($data + ['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'created_by' => auth()->id()]);
        if (in_array($data['priority'], ['high', 'critical'], true)) {
            $log->vehicle?->update([
                'status' => 'maintenance',
                'maintenance_lockout' => true,
                'maintenance_lockout_reason' => 'Dispatcher scheduled '.$data['priority'].' maintenance.',
            ]);
        }

        return back()->with('success', 'Maintenance request scheduled for mechanic follow-up.');
    }

    public function reports(): View
    {
        $trips = $this->tripsBase();

        return view('company.dispatcher.reports', [
            'statusCounts' => (clone $trips)->selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
            'completedToday' => $this->tripsBase()->whereDate('actual_arrival', today())->whereIn('status', ['delivered', 'completed'])->count(),
            'scheduledToday' => $this->tripsBase()->whereDate('planned_departure', today())->count(),
            'pendingExpenses' => Expense::where('tenant_id', $this->tenantId())->pending()->count(),
            'fuelTrips' => $this->tripsBase()->whereNotNull('fuel_consumed_liters')->where('fuel_consumed_liters', '>', 0)->with('vehicle')->latest()->limit(8)->get(),
        ]);
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()?->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function tenantCurrency(): string
    {
        return (string) (auth()->user()->tenant?->settings['currency'] ?? 'TZS');
    }

    private function shipmentsBase()
    {
        return ShipmentOrder::where('tenant_id', $this->tenantId());
    }

    private function tripsBase()
    {
        return Trip::where('tenant_id', $this->tenantId());
    }

    private function manifestsBase()
    {
        return ParcelManifest::where('tenant_id', $this->tenantId());
    }

    private function customerOptions()
    {
        return \App\Models\Customer::where('tenant_id', $this->tenantId())->with('profile')->orderBy('name')->get();
    }

    private function routeOptions(): array
    {
        return auth()->user()->tenant?->settings['routes'] ?? [];
    }

    private function tripLocationOptions(): array
    {
        $tenantId = $this->tenantId();
        $savedRoutes = collect($this->routeOptions())
            ->flatMap(function ($route) {
                $stops = $route['stops'] ?? [];
                if (is_string($stops)) {
                    $stops = preg_split('/\r\n|\r|\n/', $stops);
                }

                return array_merge([
                    $route['origin'] ?? null,
                    $route['destination'] ?? null,
                ], is_array($stops) ? $stops : []);
            });

        $tripLocations = Trip::where('tenant_id', $tenantId)
            ->select('origin_location', 'destination_location')
            ->latest()
            ->limit(300)
            ->get()
            ->flatMap(fn ($trip) => [$trip->origin_location, $trip->destination_location]);

        $vehicleLocations = Vehicle::where('tenant_id', $tenantId)
            ->select('current_location', 'home_base')
            ->get()
            ->flatMap(fn ($vehicle) => [$vehicle->current_location, $vehicle->home_base]);

        return $savedRoutes
            ->merge($tripLocations)
            ->merge($vehicleLocations)
            ->map(fn ($location) => trim((string) $location))
            ->filter()
            ->unique(fn ($location) => Str::lower($location))
            ->sort()
            ->values()
            ->all();
    }

    private function defaultTaxRate(): float
    {
        $tenant = auth()->user()->tenant;

        return (float) (data_get($tenant?->settings, 'finance.tax_rate') ?? auth()->user()?->account?->tax_rate ?? 0);
    }

    private function goodsTypeOptions(): array
    {
        return array_merge([
            'general' => 'General goods',
            'electronics' => 'Electronics',
            'agriculture' => 'Farm goods',
            'construction' => 'Building materials',
            'fuel' => 'Fuel',
        ], data_get(auth()->user()->tenant?->settings, 'booking_options.goods_types', []));
    }

    private function loadTypeOptions(): array
    {
        return array_merge([
            '' => 'Not set',
            '20ft' => '20ft container',
            '40ft' => '40ft container',
            'loose_cargo' => 'Loose goods',
            'tanker' => 'Tanker',
        ], data_get(auth()->user()->tenant?->settings, 'booking_options.load_types', []));
    }

    private function rememberBookingOption(string $group, string $label): void
    {
        $label = trim($label);

        if ($label === '') {
            return;
        }

        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $options = data_get($settings, 'booking_options.'.$group, []);
        $key = Str::slug($label, '_');

        if (! isset($options[$key])) {
            $options[$key] = $label;
            data_set($settings, 'booking_options.'.$group, $options);
            $tenant->settings = $settings;
            $tenant->save();
        }
    }

    private function bookingOptionLabel(string $group, string $key): ?string
    {
        $options = data_get(auth()->user()->tenant?->settings, 'booking_options.'.$group, []);

        return $options[$key] ?? null;
    }

    private function printSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant?->name ?? config('app.name', 'TruckFlow'),
            'phone' => $tenant?->phone,
            'email' => $tenant?->email,
            'address' => $tenant?->address,
            'tax_id' => $tenant?->tax_id,
            'invoice_terms' => 'Payment is due by the date shown on this invoice.',
            'footer_note' => 'Thank you for choosing us.',
            'accent_color' => '#7ed957',
            'show_logo' => true,
            'logo_url' => $tenant?->logo_url,
        ], $tenant?->settings['print'] ?? []);
    }

    private function routeDistanceFor(?string $origin, ?string $destination): ?float
    {
        $route = $this->routeConfigFor($origin, $destination);

        return $route && filled($route['distance_km'] ?? null) ? (float) $route['distance_km'] : null;
    }

    private function resolveShipmentCustomer(array $data): Customer
    {
        if (($data['customer_id'] ?? null) && $data['customer_id'] !== '__new') {
            $customer = Customer::where('tenant_id', $this->tenantId())->find($data['customer_id']);

            if ($customer) {
                return $customer;
            }
        }

        if (! filled($data['new_customer_name'] ?? null)) {
            throw ValidationException::withMessages([
                'customer_id' => 'Choose an existing customer or add the new customer name.',
            ]);
        }

        $customer = Customer::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'name' => $data['new_customer_name'],
            'type' => $data['new_customer_type'] ?? 'company',
            'phone' => $data['new_customer_phone'] ?? null,
            'email' => $data['new_customer_email'] ?? null,
            'address' => $data['new_customer_address'] ?? null,
            'tax_id' => $data['new_customer_tax_id'] ?? null,
            'portal_access' => (bool) ($data['new_customer_portal_access'] ?? false),
            'created_by' => auth()->id(),
        ]);

        if ($customer->portal_access && $customer->type === 'company') {
            CustomerProfile::firstOrCreate(
                ['customer_id' => $customer->id],
                [
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'allow_self_booking' => false,
                    'allow_live_tracking' => true,
                    'allow_document_upload' => false,
                    'created_by' => auth()->id(),
                ]
            );
        }

        return $customer;
    }

    private function applyCustomShipmentLabels(array &$data): void
    {
        $goodsType = $data['cargo_type'] ?? null;
        $loadType = $data['container_type'] ?? null;

        if (is_string($goodsType) && str_starts_with($goodsType, 'custom:goods:')) {
            $customLabel = $this->bookingOptionLabel('goods_types', Str::after($goodsType, 'custom:goods:'));

            if ($customLabel) {
                $data['custom_cargo_type'] = $customLabel;
                $data['cargo_type'] = 'other';
            }
        }

        if (is_string($loadType) && str_starts_with($loadType, 'custom:load:')) {
            $customLabel = $this->bookingOptionLabel('load_types', Str::after($loadType, 'custom:load:'));

            if ($customLabel) {
                $data['custom_container_type'] = $customLabel;
                $data['container_type'] = 'other';
            }
        }

        if (! in_array($data['cargo_type'] ?? null, ['electronics', 'agriculture', 'construction', 'fuel', 'general', 'other'], true)) {
            $data['cargo_type'] = 'general';
        }

        if (! in_array($data['container_type'] ?? null, ['20ft', '40ft', 'loose_cargo', 'tanker', 'other', null, ''], true)) {
            $data['container_type'] = 'loose_cargo';
        }

        if (($data['cargo_type'] ?? null) === 'other' && filled($data['custom_cargo_type'] ?? null)) {
            $this->rememberBookingOption('goods_types', $data['custom_cargo_type']);
            $data['cargo_description'] = trim('Goods type: '.$data['custom_cargo_type']."\n".($data['cargo_description'] ?? ''));
            $data['cargo_type'] = 'general';
        }

        if (($data['container_type'] ?? null) === 'other' && filled($data['custom_container_type'] ?? null)) {
            $this->rememberBookingOption('load_types', $data['custom_container_type']);
            $data['notes'] = trim('Load type: '.$data['custom_container_type']."\n".($data['notes'] ?? ''));
            $data['container_type'] = 'loose_cargo';
        }
    }

    private function normalizeShipmentMeasurement(array &$data): void
    {
        $unit = $data['measurement_unit'] ?? 'kg';
        $quantity = $data['measurement_quantity'] ?? $data['weight_kg'] ?? null;

        $data['measurement_unit'] = $unit;
        $data['measurement_quantity'] = $quantity;

        if ($quantity !== null && $unit === 'kg' && empty($data['weight_kg'])) {
            $data['weight_kg'] = $quantity;
        }

        if ($quantity !== null && $unit === 'tons' && empty($data['weight_kg'])) {
            $data['weight_kg'] = (float) $quantity * 1000;
        }
    }

    private function normalizeQuoteData(array $data): array
    {
        $charges = collect($data['charges'] ?? [])
            ->filter(fn ($charge) => filled($charge['label'] ?? null) || filled($charge['amount'] ?? null))
            ->map(fn ($charge) => [
                'label' => filled($charge['label'] ?? null) ? trim($charge['label']) : 'Additional charge',
                'amount' => round((float) ($charge['amount'] ?? 0), 2),
            ])
            ->values()
            ->all();

        $transportRate = round((float) ($data['transport_rate'] ?? $data['quoted_amount'] ?? 0), 2);
        $subtotal = $transportRate + collect($charges)->sum('amount');
        $taxRate = round((float) ($data['tax_rate'] ?? $this->defaultTaxRate()), 2);
        $tax = round($subtotal * ($taxRate / 100), 2);
        $total = $subtotal + $tax;

        return [
            'total' => $total,
            'breakdown' => [
                'transport_rate' => $transportRate,
                'charges' => $charges,
                'subtotal' => $subtotal,
                'tax_rate' => $taxRate,
                'tax_amount' => $tax,
                'total' => $total,
            ],
        ];
    }

    private function availableVehicles(?string $origin = null)
    {
        return Vehicle::where('tenant_id', $this->tenantId())
            ->where('status', 'available')
            ->where('maintenance_lockout', false)
            ->whereNull('retired_at')
            ->when(filled($origin), function ($query) use ($origin) {
                $normalizedOrigin = Str::of((string) $origin)->lower()->squish()->toString();

                $query->where(function ($query) use ($normalizedOrigin, $origin) {
                    $query->whereNull('current_location')
                        ->orWhereRaw('LOWER(TRIM(current_location)) = ?', [$normalizedOrigin])
                        ->orWhere('current_location', $origin);
                });
            })
            ->orderBy('registration_number');
    }

    private function availableDrivers()
    {
        return Driver::where('tenant_id', $this->tenantId())
            ->where('status', 'active')
            ->where('availability_status', 'available')
            ->where('license_expiry', '>', now())
            ->orderBy('name');
    }

    private function maintenanceVehicles()
    {
        return Vehicle::where('tenant_id', $this->tenantId())
            ->where(function ($query) {
                $query->where('maintenance_lockout', true)
                    ->orWhere('status', 'maintenance')
                    ->orWhereColumn('current_odometer_km', '>=', 'next_service_odometer');
            });
    }

    private function vehicleCanDispatch(Vehicle $vehicle): bool
    {
        return $vehicle->status === 'available' && !$vehicle->maintenance_lockout && !$vehicle->retired_at;
    }

    private function ensureVehicleCanStartFrom(Vehicle $vehicle, ?string $origin): void
    {
        $origin = trim((string) $origin);
        abort_if($origin === '', 422, 'Trip origin is required before selecting a vehicle.');

        if (blank($vehicle->current_location)) {
            $vehicle->forceFill([
                'current_location' => $origin,
                'home_base' => $vehicle->home_base ?: $origin,
                'available_from' => $vehicle->available_from ?: now(),
                'location_source' => 'first_assigned_route',
            ])->save();

            return;
        }

        abort_unless(
            $this->sameOperationalLocation($vehicle->current_location, $origin),
            422,
            'Vehicle '.$vehicle->registration_number.' is in '.$vehicle->current_location.'. Choose a vehicle in '.$origin.' or create a reposition trip.'
        );
    }

    private function sameOperationalLocation(?string $first, ?string $second): bool
    {
        return Str::of((string) $first)->lower()->squish()->toString()
            === Str::of((string) $second)->lower()->squish()->toString();
    }

    private function driverCanDispatch(Driver $driver): bool
    {
        return $driver->status === 'active'
            && $driver->availability_status === 'available'
            && $driver->license_expiry
            && $driver->license_expiry->isFuture();
    }

    private function vehicleAvailableForManifest(Vehicle $vehicle, ParcelManifest $manifest): bool
    {
        return ! ParcelManifest::where('tenant_id', $this->tenantId())
            ->whereIn('status', ['open', 'loading', 'closed'])
            ->whereNull('trip_id')
            ->where('id', '!=', $manifest->id)
            ->where('vehicle_id', $vehicle->id)
            ->exists();
    }

    private function driverAvailableForManifest(Driver $driver, ParcelManifest $manifest): bool
    {
        return ! ParcelManifest::where('tenant_id', $this->tenantId())
            ->whereIn('status', ['open', 'loading', 'closed'])
            ->whereNull('trip_id')
            ->where('id', '!=', $manifest->id)
            ->where('driver_id', $driver->id)
            ->exists();
    }

    private function nextOrderNumber(): string
    {
        return TenantReference::make('SO', ShipmentOrder::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function nextTripNumber(): string
    {
        return TenantReference::make('TR', Trip::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function nextInvoiceNumber(): string
    {
        return TenantReference::make('INV', Invoice::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function createInvoiceFromAcceptedShipment(ShipmentOrder $shipment): Invoice
    {
        $existing = $shipment->invoices()->first();

        if ($existing) {
            return $existing;
        }

        $subtotal = (float) ($shipment->quote_breakdown['subtotal'] ?? $shipment->final_amount ?? $shipment->quoted_amount ?? 0);
        abort_unless($subtotal > 0, 422, 'The accepted quote does not have an invoice amount.');

        $tax = (float) ($shipment->quote_breakdown['tax_amount'] ?? 0);

        return Invoice::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $shipment->tenant_id,
            'invoice_number' => $this->nextInvoiceNumber(),
            'shipment_order_id' => $shipment->id,
            'customer_id' => $shipment->customer_id,
            'issue_date' => today(),
            'due_date' => today()->addDays((int) ($shipment->customer?->payment_terms_days ?? 30)),
            'subtotal' => $subtotal,
            'tax_amount' => $tax,
            'total_amount' => $subtotal + $tax,
            'currency' => $shipment->currency ?? 'TZS',
            'status' => 'draft',
            'created_by' => auth()->id(),
        ]);
    }

    private function tripHistory(Trip $trip, string $status, ?string $notes = null): void
    {
        TripStatusHistory::create([
            'id' => (string) Str::uuid(),
            'trip_id' => $trip->id,
            'status' => $status,
            'changed_by_user_id' => auth()->id(),
            'source' => 'dispatcher',
            'notes' => $notes,
        ]);
    }

    private function shipmentHistory(ShipmentOrder $shipment, string $status, ?string $notes = null): void
    {
        ShipmentOrderStatusHistory::create([
            'id' => (string) Str::uuid(),
            'shipment_order_id' => $shipment->id,
            'status' => $status,
            'source' => 'dispatcher',
            'notes' => $notes,
        ]);
    }

    private function syncEnterpriseConsignment(ShipmentOrder $shipment, Trip $trip): void
    {
        $consignment = Consignment::firstOrNew(['shipment_order_id' => $shipment->id]);
        if (!$consignment->exists) {
            $consignment->id = (string) Str::uuid();
            $consignment->consignment_number = 'CNS-'.$shipment->order_number;
            $consignment->tracking_number = $shipment->order_number;
        }
        $consignment->fill([
            'tenant_id' => $shipment->tenant_id,
            'trip_id' => $trip->id,
            'cargo_owner_type' => 'enterprise',
            'enterprise_id' => $shipment->customer_id,
            'description' => $shipment->cargo_description ?: $shipment->cargo_type,
            'weight_kg' => $shipment->weight_kg ?: 0,
            'volume_cbm' => $shipment->volume_cbm,
            'quantity_units' => 1,
            'freight_charge' => $shipment->final_amount ?: ($shipment->quoted_amount ?: 0),
            'currency' => $shipment->currency,
            'payment_status' => $shipment->payment_status === 'paid' ? 'paid' : 'credit',
            'status' => 'assigned',
        ])->save();

        $this->assignConsignmentStops($consignment, $trip, $shipment->origin_location, $shipment->destination_location);
    }

    private function syncIndividualConsignment(\App\Models\Waybill $waybill, Trip $trip): void
    {
        $consignment = Consignment::firstOrNew(['waybill_id' => $waybill->id]);
        if (!$consignment->exists) {
            $consignment->id = (string) Str::uuid();
            $consignment->consignment_number = 'CNS-'.$waybill->tracking_number;
            $consignment->tracking_number = $waybill->tracking_number;
        }
        $consignment->fill([
            'tenant_id' => $waybill->tenant_id,
            'trip_id' => $trip->id,
            'cargo_owner_type' => 'individual',
            'individual_name' => $waybill->shipper_name,
            'individual_phone' => $waybill->shipper_phone,
            'individual_email' => $waybill->shipper_email,
            'consignee_name' => $waybill->consignee_name,
            'consignee_phone' => $waybill->consignee_phone,
            'consignee_address' => $waybill->destination_location,
            'description' => $waybill->package_description,
            'weight_kg' => $waybill->weight_kg ?: 0,
            'quantity_units' => $waybill->pieces ?: 1,
            'declared_value' => $waybill->declared_value ?: 0,
            'freight_charge' => $waybill->amount ?: 0,
            'currency' => $waybill->currency,
            'payment_status' => in_array($waybill->payment_status, ['paid', 'credit'], true) ? $waybill->payment_status : 'unpaid',
            'status' => $waybill->status,
        ])->save();

        $this->assignConsignmentStops($consignment, $trip, $waybill->origin_location, $waybill->destination_location);
    }

    private function ensureDefaultTripStops(Trip $trip): void
    {
        if ($trip->stops()->exists()) {
            return;
        }

        $locations = collect([$trip->origin_location])
            ->merge($this->routeStopsFor($trip->origin_location, $trip->destination_location))
            ->push($trip->destination_location)
            ->map(fn ($location) => trim((string) $location))
            ->filter()
            ->unique(fn ($location) => $this->normalizeRouteLocation($location))
            ->values();

        $lastIndex = $locations->count() - 1;

        $locations->each(function (string $location, int $index) use ($trip, $lastIndex) {
            $isFirst = $index === 0;
            $isLast = $index === $lastIndex;

            TripStop::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'stop_order' => $index + 1,
                'location' => $location,
                'lat' => $isFirst ? $trip->origin_lat : ($isLast ? $trip->destination_lat : null),
                'lng' => $isFirst ? $trip->origin_lng : ($isLast ? $trip->destination_lng : null),
                'stop_type' => $isFirst ? 'loading' : 'dropoff',
                'status' => $this->initialTripStopStatus($trip, $isFirst, $isLast),
                'planned_arrival_at' => $isFirst ? $trip->planned_departure : ($isLast ? $trip->planned_arrival : null),
                'actual_arrival_at' => $isFirst ? $trip->actual_departure : ($isLast ? $trip->actual_arrival : null),
                'completed_at' => $this->initialTripStopCompletedAt($trip, $isFirst, $isLast),
            ]);
        });
    }

    private function routeConfigFor(?string $origin, ?string $destination): ?array
    {
        $originKey = Str::of((string) $origin)->lower()->squish()->toString();
        $destinationKey = Str::of((string) $destination)->lower()->squish()->toString();

        if ($originKey === '' || $destinationKey === '') {
            return null;
        }

        return collect($this->routeOptions())->first(function ($route) use ($originKey, $destinationKey) {
            return Str::of((string) ($route['origin'] ?? ''))->lower()->squish()->toString() === $originKey
                && Str::of((string) ($route['destination'] ?? ''))->lower()->squish()->toString() === $destinationKey;
        });
    }

    private function routeStopsFor(?string $origin, ?string $destination): array
    {
        $route = $this->routeConfigFor($origin, $destination);
        $stops = $route['stops'] ?? [];

        if (is_string($stops)) {
            $stops = preg_split('/\r\n|\r|\n/', $stops);
        }

        return collect($stops ?? [])
            ->map(fn ($stop) => trim((string) $stop))
            ->filter()
            ->unique(fn ($stop) => $this->normalizeRouteLocation($stop))
            ->values()
            ->all();
    }

    private function initialTripStopStatus(Trip $trip, bool $isFirst, bool $isLast): string
    {
        if ($isFirst) {
            return $trip->actual_departure || $trip->status !== 'planned' ? 'completed' : 'pending';
        }

        if ($isLast) {
            return in_array($trip->status, ['delivered', 'completed'], true) ? 'completed' : ($trip->status === 'arrived' ? 'arrived' : 'pending');
        }

        return 'pending';
    }

    private function initialTripStopCompletedAt(Trip $trip, bool $isFirst, bool $isLast): mixed
    {
        if ($isFirst) {
            return $trip->actual_departure;
        }

        if ($isLast && in_array($trip->status, ['delivered', 'completed'], true)) {
            return $trip->actual_arrival ?: now();
        }

        return null;
    }

    private function assignConsignmentStops(Consignment $consignment, Trip $trip, ?string $origin, ?string $destination): void
    {
        $this->ensureDefaultTripStops($trip);

        $stops = $trip->stops()->get();
        $pickupStop = $this->findRouteStop($stops, $origin) ?: $stops->firstWhere('stop_type', 'loading') ?: $stops->first();
        $dropoffStop = $this->findRouteStop($stops, $destination) ?: $stops->last();

        $consignment->update([
            'pickup_stop_id' => $pickupStop?->id,
            'dropoff_stop_id' => $dropoffStop?->id,
        ]);
    }

    private function assignMatchingConsignmentsToStop(Trip $trip, TripStop $stop): void
    {
        $normalizedStop = $this->normalizeRouteLocation($stop->location);

        $trip->consignments()
            ->with(['shipmentOrder', 'waybill'])
            ->get()
            ->each(function (Consignment $consignment) use ($normalizedStop, $stop) {
                $destination = $consignment->waybill?->destination_location
                    ?: $consignment->shipmentOrder?->destination_location
                    ?: $consignment->consignee_address;

                if ($this->normalizeRouteLocation($destination) === $normalizedStop) {
                    $consignment->update(['dropoff_stop_id' => $stop->id]);
                }
            });
    }

    private function applyTripStopStatus(Trip $trip, TripStop $stop, string $status, ?string $notes = null, string $source = 'dispatcher'): void
    {
        $timestamp = now();
        $updates = [
            'status' => $status,
        ];

        if (in_array($status, ['arrived', 'completed'], true)) {
            $updates['actual_arrival_at'] = $stop->actual_arrival_at ?: $timestamp;
        }

        if (in_array($status, ['completed', 'skipped'], true)) {
            $updates['completed_at'] = $stop->completed_at ?: $timestamp;
        }

        $notePrefix = match ($status) {
            'arrived' => 'Reached stop',
            'completed' => 'Completed stop',
            'skipped' => 'Bypassed stop',
            default => 'Updated stop',
        };
        $updates['notes'] = trim(collect([$stop->notes, $notePrefix.': '.($notes ?: $source)])->filter()->implode("\n"));

        $stop->update($updates);

        if ($status === 'arrived' && ! in_array($trip->status, ['arrived', 'delivered', 'completed', 'cancelled'], true)) {
            $trip->update([
                'status' => 'in_transit',
                'current_location_lat' => $stop->lat ?: $trip->current_location_lat,
                'current_location_lng' => $stop->lng ?: $trip->current_location_lng,
                'last_gps_update_at' => filled($stop->lat) && filled($stop->lng) ? $timestamp : $trip->last_gps_update_at,
            ]);
        }

        $this->tripHistory($trip, $trip->status, $notePrefix.' '.$stop->location.'.'.($notes ? ' '.$notes : ''));
    }

    private function closeRemainingTripStops(Trip $trip, string $finalStatus = 'completed'): void
    {
        $stops = $trip->stops()->orderBy('stop_order')->get();
        $lastOrder = (int) $stops->max('stop_order');

        $stops
            ->whereNotIn('status', ['completed', 'skipped'])
            ->each(function (TripStop $stop) use ($lastOrder, $finalStatus) {
                $status = $finalStatus === 'skipped'
                    ? 'skipped'
                    : (in_array($stop->stop_order, [1, $lastOrder], true) ? 'completed' : 'skipped');

                $timestamp = now();
                $stop->update([
                    'status' => $status,
                    'actual_arrival_at' => $status === 'completed' ? ($stop->actual_arrival_at ?: $timestamp) : $stop->actual_arrival_at,
                    'completed_at' => $stop->completed_at ?: $timestamp,
                    'notes' => trim(collect([
                        $stop->notes,
                        $status === 'skipped'
                            ? 'Automatically bypassed when the trip was closed.'
                            : 'Automatically completed when the trip was closed.',
                    ])->filter()->implode("\n")),
                ]);
            });
    }

    private function findRouteStop($stops, ?string $location): ?TripStop
    {
        $normalized = $this->normalizeRouteLocation($location);

        if ($normalized === '') {
            return null;
        }

        return $stops->first(fn (TripStop $stop) => $this->normalizeRouteLocation($stop->location) === $normalized);
    }

    private function ensureShipment(ShipmentOrder $shipment): void
    {
        abort_unless($shipment->tenant_id === $this->tenantId(), 404);
    }

    private function ensureTrip(Trip $trip): void
    {
        abort_unless($trip->tenant_id === $this->tenantId(), 404);
    }

    private function ensureTripStop(Trip $trip, TripStop $stop): void
    {
        abort_unless($stop->tenant_id === $this->tenantId() && $stop->trip_id === $trip->id, 404);
    }

    private function ensureManifest(ParcelManifest $manifest): void
    {
        abort_unless($manifest->tenant_id === $this->tenantId(), 404);
    }

    private function sameRouteDirection(?string $first, ?string $second): bool
    {
        return $this->normalizeRouteLocation($first) === $this->normalizeRouteLocation($second);
    }

    private function normalizeRouteLocation(?string $location): string
    {
        return trim(strtolower((string) $location));
    }

    private function ensureSos(DriverSosAlert $alert): void
    {
        abort_unless($alert->tenant_id === $this->tenantId(), 404);
    }

    private function ensureExpense(Expense $expense): void
    {
        abort_unless($expense->tenant_id === $this->tenantId(), 404);
    }

    private function expenseForAction(Expense $expense): Expense
    {
        return Expense::with([
            'tenant',
            'createdBy',
            'approvedBy',
            'trip.vehicle',
            'trip.driver',
            'driver',
            'vehicle',
            'maintenanceLog.vehicle',
            'workshopRequest.vehicle',
        ])
            ->where('tenant_id', $this->tenantId())
            ->findOrFail($expense->id);
    }

    private function ensureExpenseReceiptCanApprove(Expense $expense): void
    {
        abort_if($expense->receipt_required && ! $expense->has_receipt, 422, 'A receipt is required before approving this expense.');
        abort_if($expense->duplicate_receipt_count > 0, 422, 'This receipt number appears on another expense. Flag or reject it before approval.');
    }

    private function expensePolicy(): array
    {
        $tenant = auth()->user()->tenant;
        $policy = $tenant?->settings['expense_policy'] ?? [];
        $customCategories = collect($tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(fn ($category) => [$category['key'] => array_merge($category, ['custom' => true])])
            ->all();

        return collect(Expense::defaultExpensePolicy() + $customCategories)
            ->except(['insurance', 'road_license', 'permits'])
            ->map(fn (array $defaults, string $category) => array_merge($defaults, $policy[$category] ?? []))
            ->all();
    }

    private function ensureIncident(TripExceptionReport $incident): void
    {
        abort_unless($incident->tenant_id === $this->tenantId(), 404);
    }

    private function createIncidentWorkshopRequest(TripExceptionReport $incident, string $notes): void
    {
        $incident->loadMissing('trip.vehicle');
        $vehicle = $incident->trip?->vehicle;
        if (!$vehicle) {
            return;
        }

        WorkshopRequest::firstOrCreate(
            [
                'tenant_id' => $this->tenantId(),
                'source_type' => 'breakdown',
                'source_id' => $incident->id,
            ],
            [
                'id' => (string) Str::uuid(),
                'request_number' => $this->nextWorkshopRequestNumber(),
                'vehicle_id' => $vehicle->id,
                'urgency' => in_array($incident->severity, ['high', 'critical'], true) ? $incident->severity : 'medium',
                'status' => 'pending',
                'description' => ucfirst(str_replace('_', ' ', $incident->type)).' incident: '.$incident->description,
                'requested_by' => auth()->id(),
                'notes' => $notes,
            ]
        );
    }

    private function nextWorkshopRequestNumber(): string
    {
        return TenantReference::make('WR', WorkshopRequest::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }
}
