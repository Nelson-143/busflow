<?php

namespace App\Http\Controllers\Company\Driver;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverPreTripInspection;
use App\Models\DriverSosAlert;
use App\Models\DriverVehicleAssignment;
use App\Models\Expense;
use App\Models\GpsTrackingLog;
use App\Models\Invoice;
use App\Models\ProofOfDelivery;
use App\Models\Trip;
use App\Models\TripExceptionReport;
use App\Models\TripStatusHistory;
use App\Models\TripStop;
use App\Services\SmsService;
use App\Support\ApprovalFlow;
use App\Support\TenantReference;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DriverPortalController extends Controller
{
    public function dashboard(): View
    {
        $driver = $this->driver();
        $currentTrip = $driver->trips()->with([
            'shipmentOrder.customer',
            'vehicle',
            'proofOfDelivery',
        ])
            ->withCount('consignments')
            ->whereNotIn('status', ['delivered', 'completed', 'cancelled'])
            ->latest()
            ->first();

        return view('company.driver.dashboard', [
            'driver' => $driver->load(['tenant', 'documents', 'currentVehicle.vehicle']),
            'currentTrip' => $currentTrip,
            'upcomingTrips' => $driver->trips()
                ->with([
                    'vehicle',
                    'stops',
                ])
                ->withCount('consignments')
                ->where('status', 'planned')
                ->latest()
                ->limit(5)
                ->get(),
            'expenses' => $driver->expenses()
                ->with(['tenant', 'createdBy', 'approvedBy', 'trip.vehicle'])
                ->latest()
                ->limit(5)
                ->get(),
            'stats' => [
                'trips' => $driver->trips()->count(),
                'active' => $driver->trips()->whereNotIn('status', ['delivered', 'completed', 'cancelled'])->count(),
                'pending_expenses' => $driver->expenses()->where('status', 'pending')->count(),
                'approved_month' => (float) $driver->expenses()->whereIn('status', ['approved', 'reimbursed'])->whereMonth('expense_date', now()->month)->sum('amount'),
            ],
        ]);
    }

    public function trips(): View
    {
        return view('company.driver.trips.index', [
            'driver' => $this->driver(),
            'trips' => $this->driver()->trips()
                ->with([
                    'vehicle',
                    'shipmentOrder.customer',
                    'proofOfDelivery',
                    'stops',
                ])
                ->withCount('consignments')
                ->latest()
                ->paginate(10),
        ]);
    }

    public function profile(): View
    {
        $driver = $this->driver()->load(['tenant', 'documents', 'currentVehicle.vehicle']);

        return view('company.driver.profile', [
            'driver' => $driver,
            'stats' => [
                'trips' => $driver->trips()->count(),
                'completed' => $driver->trips()->whereIn('status', ['delivered', 'completed'])->count(),
                'pending_expenses' => $driver->expenses()->where('status', 'pending')->count(),
                'documents' => $driver->documents()->count(),
            ],
        ]);
    }

    public function createExpense(Request $request): View
    {
        $driver = $this->driver();
        $activeTrips = $driver->trips()
            ->with([
                'vehicle',
                'shipmentOrder.customer',
                'stops',
                'consignments' => fn ($query) => $query->with(['enterprise', 'shipmentOrder.customer', 'waybill', 'pickupStop', 'dropoffStop']),
            ])
            ->whereNotIn('status', ['delivered', 'completed', 'cancelled'])
            ->latest()
            ->get();

        $selectedTrip = $request->filled('trip')
            ? $activeTrips->firstWhere('id', $request->query('trip'))
            : $activeTrips->first();

        return view('company.driver.expenses.create', [
            'driver' => $driver,
            'activeTrips' => $activeTrips,
            'selectedTrip' => $selectedTrip,
            'expensePolicy' => $this->expensePolicy(),
        ]);
    }

    public function storeExpense(Request $request): RedirectResponse
    {
        $driver = $this->driver();

        $data = $request->validate([
            'trip_id' => [
                'required',
                Rule::exists('trips', 'id')->where(fn ($query) => $query
                    ->where('tenant_id', $driver->tenant_id)
                    ->where('driver_id', $driver->id)),
            ],
        ]);

        $trip = Trip::where('tenant_id', $driver->tenant_id)
            ->where('driver_id', $driver->id)
            ->findOrFail($data['trip_id']);

        $this->ensureTrip($trip);

        return $this->persistDriverExpense($request, $trip);
    }

    public function showTrip(Trip $trip): View
    {
        $this->ensureTrip($trip);
        $consignmentRelations = ['enterprise', 'shipmentOrder.customer', 'waybill', 'pickupStop', 'dropoffStop'];
        $trip->load([
            'vehicle',
            'shipmentOrder.customer',
            'expenses',
            'proofOfDelivery',
            'preTripInspection',
            'statusHistory',
            'stops.dropoffConsignments' => fn ($query) => $query->with($consignmentRelations),
            'consignments' => fn ($query) => $query->with($consignmentRelations),
        ]);
        $trip->consignments->loadMissing($consignmentRelations);
        $trip->stops->each(fn ($stop) => $stop->dropoffConsignments->loadMissing($consignmentRelations));

        return view('company.driver.trips.show', [
            'driver' => $this->driver(),
            'trip' => $trip,
            'expensePolicy' => $this->expensePolicy(),
        ]);
    }

    public function startTrip(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless($trip->status === 'planned', 422, 'This trip cannot be started.');
        abort_unless($trip->preTripInspection && $trip->preTripInspection->status === 'submitted', 422, 'Complete the pre-trip inspection before starting this trip.');

        $data = $request->validate([
            'current_location_lat' => ['nullable', 'numeric'],
            'current_location_lng' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);

        $trip->update([
            'status' => 'in_transit',
            'actual_departure' => $trip->actual_departure ?: now(),
            'current_location_lat' => $data['current_location_lat'] ?? $trip->current_location_lat,
            'current_location_lng' => $data['current_location_lng'] ?? $trip->current_location_lng,
            'last_gps_update_at' => now(),
        ]);
        $this->updateVehicleOperationalLocation($trip, $trip->origin_location, 'trip_started', $trip->planned_departure);
        $this->markTripStop($trip, 'loading', 'completed', now());
        $this->tripHistory($trip, 'in_transit', $data['notes'] ?? 'Trip started by driver.');

        return back()->with('success', 'Trip started. The dispatcher board can now show the latest trip position.');
    }

    public function submitPreTripInspection(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless($trip->status === 'planned', 422, 'Pre-trip inspection is only allowed before departure.');

        $data = $request->validate([
            'walkaround_photos.front' => ['nullable', 'image', 'max:5120'],
            'walkaround_photos.left' => ['nullable', 'image', 'max:5120'],
            'walkaround_photos.right' => ['nullable', 'image', 'max:5120'],
            'walkaround_photos.rear' => ['nullable', 'image', 'max:5120'],
            'walkaround_photos.under_carriage' => ['nullable', 'image', 'max:5120'],
            'tire_pressures.front_left' => ['nullable', 'numeric', 'min:0'],
            'tire_pressures.front_right' => ['nullable', 'numeric', 'min:0'],
            'tire_pressures.rear_left_outer' => ['nullable', 'numeric', 'min:0'],
            'tire_pressures.rear_left_inner' => ['nullable', 'numeric', 'min:0'],
            'tire_pressures.rear_right_outer' => ['nullable', 'numeric', 'min:0'],
            'tire_pressures.rear_right_inner' => ['nullable', 'numeric', 'min:0'],
            'safety_checks.fire_extinguisher' => ['nullable', 'boolean'],
            'safety_checks.warning_triangle' => ['nullable', 'boolean'],
            'safety_checks.first_aid_kit' => ['nullable', 'boolean'],
            'safety_checks.spare_tire' => ['nullable', 'boolean'],
            'safety_checks.tool_kit' => ['nullable', 'boolean'],
            'fluid_light_checks.oil_level' => ['nullable', 'boolean'],
            'fluid_light_checks.coolant_level' => ['nullable', 'boolean'],
            'fluid_light_checks.brake_fluid' => ['nullable', 'boolean'],
            'fluid_light_checks.headlights' => ['nullable', 'boolean'],
            'fluid_light_checks.turn_signals' => ['nullable', 'boolean'],
            'fluid_light_checks.brake_lights' => ['nullable', 'boolean'],
            'starting_odometer' => ['required', 'numeric', 'min:0'],
            'fuel_level_percent' => ['required', 'integer', 'min:0', 'max:100'],
            'gps_lat' => ['nullable', 'numeric'],
            'gps_lng' => ['nullable', 'numeric'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['walkaround_photos'] = $this->storePhotoGroup($request, 'walkaround_photos', 'driver/pre-trip');

        $inspection = DriverPreTripInspection::firstOrNew(['trip_id' => $trip->id]);
        if (!$inspection->exists) {
            $inspection->id = (string) Str::uuid();
        }
        $inspection->fill([
            'tenant_id' => $trip->tenant_id,
            'driver_id' => $this->driver()->id,
            'walkaround_photos' => $data['walkaround_photos'] ?? [],
            'tire_pressures' => $data['tire_pressures'] ?? [],
            'safety_checks' => $this->booleanGroup($data['safety_checks'] ?? []),
            'fluid_light_checks' => $this->booleanGroup($data['fluid_light_checks'] ?? []),
            'starting_odometer' => $data['starting_odometer'],
            'fuel_level_percent' => $data['fuel_level_percent'],
            'gps_lat' => $data['gps_lat'] ?? null,
            'gps_lng' => $data['gps_lng'] ?? null,
            'notes' => $data['notes'] ?? null,
            'status' => 'submitted',
            'submitted_at' => now(),
        ])->save();

        $trip->update(['starting_odometer' => $data['starting_odometer']]);
        $this->tripHistory($trip, $trip->status, 'Pre-trip inspection submitted by driver.');

        return back()->with('success', 'Pre-trip inspection submitted. You can now start the trip.');
    }

    public function updateLocation(Request $request, Trip $trip): RedirectResponse|JsonResponse
    {
        $this->ensureTrip($trip);
        $data = $request->validate([
            'lat' => ['required', 'numeric'],
            'lng' => ['required', 'numeric'],
            'speed_kmh' => ['nullable', 'numeric', 'min:0'],
            'heading' => ['nullable', 'numeric'],
            'accuracy_meters' => ['nullable', 'numeric', 'min:0'],
        ]);

        GpsTrackingLog::create([
            'id' => (string) Str::uuid(),
            'trip_id' => $trip->id,
            'vehicle_id' => $trip->vehicle_id,
            'lat' => $data['lat'],
            'lng' => $data['lng'],
            'speed_kmh' => $data['speed_kmh'] ?? null,
            'heading' => $data['heading'] ?? null,
            'accuracy_meters' => $data['accuracy_meters'] ?? null,
            'recorded_at' => now(),
            'received_at' => now(),
        ]);

        $trip->update([
            'current_location_lat' => $data['lat'],
            'current_location_lng' => $data['lng'],
            'last_gps_update_at' => now(),
        ]);

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Location updated.',
                'recorded_at' => now()->toIso8601String(),
            ]);
        }

        return back()->with('success', 'Location updated.');
    }

    public function markArrived(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless($trip->status === 'in_transit', 422, 'This trip is not ready for destination arrival.');

        $data = $request->validate([
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'accuracy_meters' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($trip, $data) {
            if (filled($data['lat'] ?? null) && filled($data['lng'] ?? null)) {
                GpsTrackingLog::create([
                    'id' => (string) Str::uuid(),
                    'trip_id' => $trip->id,
                    'vehicle_id' => $trip->vehicle_id,
                    'lat' => $data['lat'],
                    'lng' => $data['lng'],
                    'accuracy_meters' => $data['accuracy_meters'] ?? null,
                    'recorded_at' => now(),
                    'received_at' => now(),
                ]);
            }

            $trip->update([
                'status' => 'arrived',
                'actual_arrival' => $trip->actual_arrival ?: now(),
                'current_location_lat' => $data['lat'] ?? $trip->current_location_lat,
                'current_location_lng' => $data['lng'] ?? $trip->current_location_lng,
                'last_gps_update_at' => now(),
            ]);
            $this->completeStopsOnDestinationArrival($trip);
            $this->updateVehicleOperationalLocation($trip, $trip->destination_location, 'arrived_at_stop');

            $this->tripHistory($trip, 'arrived', $data['notes'] ?? 'Driver arrived at destination.');
        });

        $this->notifyEnterpriseArrival($trip);

        return back()->with('success', 'Arrival saved. You can now capture delivery proof.');
    }

    public function updateTripStopStatus(Request $request, Trip $trip, TripStop $stop): RedirectResponse
    {
        $this->ensureTrip($trip);
        $this->ensureTripStop($trip, $stop);
        abort_if(in_array($trip->status, ['delivered', 'completed', 'cancelled'], true), 422, 'This trip is already closed.');

        $data = $request->validate([
            'status' => ['required', Rule::in(['arrived', 'completed', 'skipped'])],
            'lat' => ['nullable', 'numeric'],
            'lng' => ['nullable', 'numeric'],
            'accuracy_meters' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($trip, $stop, $data) {
            if (filled($data['lat'] ?? null) && filled($data['lng'] ?? null)) {
                GpsTrackingLog::create([
                    'id' => (string) Str::uuid(),
                    'trip_id' => $trip->id,
                    'vehicle_id' => $trip->vehicle_id,
                    'lat' => $data['lat'],
                    'lng' => $data['lng'],
                    'accuracy_meters' => $data['accuracy_meters'] ?? null,
                    'recorded_at' => now(),
                    'received_at' => now(),
                ]);

                $trip->update([
                    'current_location_lat' => $data['lat'],
                    'current_location_lng' => $data['lng'],
                    'last_gps_update_at' => now(),
                ]);
            }

            $this->applyTripStopStatus($trip, $stop, $data['status'], $data['notes'] ?? null, 'driver');
            $this->updateVehicleOperationalLocation($trip, $stop->location, 'driver_stop_'.$data['status']);
        });

        return back()->with('success', 'Stop updated.');
    }

    public function logExpense(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);

        return $this->persistDriverExpense($request, $trip);
    }

    private function persistDriverExpense(Request $request, Trip $trip): RedirectResponse
    {
        $expensePolicy = $this->expensePolicy();
        $data = $request->validate([
            'category' => ['required', Rule::in(array_keys($expensePolicy))],
            'amount' => ['nullable', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'receipt_number' => ['nullable', 'string', 'max:120'],
            'receipt_photo_url' => ['nullable', 'image', 'max:5120'],
            'partner_station' => ['nullable', 'string', 'max:160'],
            'fuel_liters' => ['nullable', 'numeric', 'min:0'],
            'odometer_km' => ['nullable', 'numeric', 'min:0'],
            'location_lat' => ['nullable', 'numeric'],
            'location_lng' => ['nullable', 'numeric'],
            'expense_date' => ['nullable', 'date'],
        ]);

        $policy = $expensePolicy[$data['category']];

        $data['amount'] = (float) ($data['amount'] ?? 0);

        if ($data['amount'] <= 0 && ! in_array($policy['method'], ['partner_station', 'fuel_card', 'company_account'], true)) {
            return back()->withErrors(['amount' => 'Enter the amount spent for this expense method.'])->withInput();
        }

        if ($policy['method'] === 'partner_station' && blank($data['partner_station'] ?? null)) {
            return back()->withErrors(['partner_station' => 'Select the fuel station used for this trip expense.'])->withInput();
        }

        $data['receipt_photo_url'] = $this->storeUploadedPhoto($request, 'receipt_photo_url', 'driver/expenses');

        if (($policy['receipt_required'] ?? false) && blank($data['receipt_photo_url']) && blank($data['receipt_number'] ?? null)) {
            return back()->withErrors(['receipt_photo_url' => 'A receipt photo or receipt number is required by the company expense policy.'])->withInput();
        }

        $data['description'] = $this->expenseDescription($data, $policy);

        $expenseData = collect($data)
            ->only(['category', 'amount', 'description', 'receipt_number', 'receipt_photo_url', 'location_lat', 'location_lng', 'expense_date'])
            ->all();
        $expenseData['custom_category'] = $policy['custom'] ?? false ? $policy['label'] : null;
        $expenseData['category'] = $policy['custom'] ?? false ? 'other' : $expenseData['category'];
        $approvalFlow = ($policy['approval_flow_enabled'] ?? false)
            ? ApprovalFlow::normalize($policy['approval_flow'] ?? [$policy['approval'] ?? 'dispatcher'])
            : ApprovalFlow::normalize([$policy['approval'] ?? 'dispatcher']);

        Expense::create($expenseData + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $trip->tenant_id,
            'trip_id' => $trip->id,
            'driver_id' => $this->driver()->id,
            'vehicle_id' => $trip->vehicle_id,
            'currency' => $this->driver()->tenant?->settings['currency'] ?? 'TZS',
            'expense_date' => $data['expense_date'] ?? now()->toDateString(),
            'status' => 'pending',
            'source_role' => 'driver',
            'created_by' => auth()->id(),
            'approval_flow' => $approvalFlow,
            'approval_step' => 0,
            'approval_history' => [],
            'fraud_flag' => in_array('owner', $approvalFlow, true),
            'fraud_reason' => in_array('owner', $approvalFlow, true) ? 'Owner approval required by company expense policy.' : null,
        ]);

        return back()->with('success', 'Expense submitted for approval.');
    }

    public function sendSos(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        $data = $request->validate([
            'incident_type' => ['required', Rule::in(['accident', 'breakdown', 'theft', 'fire', 'other'])],
            'message' => ['required', 'string', 'min:10'],
            'photos' => ['nullable', 'array'],
            'photos.*' => ['image', 'max:5120'],
            'location_lat' => ['nullable', 'numeric'],
            'location_lng' => ['nullable', 'numeric'],
        ]);

        $data['photos'] = $this->storeUploadedPhotos($request, 'photos', 'driver/incidents');

        DB::transaction(function () use ($trip, $data) {
            $lat = $data['location_lat'] ?? $trip->current_location_lat;
            $lng = $data['location_lng'] ?? $trip->current_location_lng;

            DriverSosAlert::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'driver_id' => $this->driver()->id,
                'vehicle_id' => $trip->vehicle_id,
                'message' => strtoupper($data['incident_type']).': '.$data['message'],
                'location_lat' => $lat,
                'location_lng' => $lng,
                'status' => 'open',
                'synced_at' => now(),
            ]);

            TripExceptionReport::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'type' => $data['incident_type'],
                'severity' => in_array($data['incident_type'], ['accident', 'fire', 'theft'], true) ? 'critical' : 'high',
                'description' => $data['message'],
                'photos' => $data['photos'] ?: null,
                'location_lat' => $lat,
                'location_lng' => $lng,
                'reported_by' => auth()->id(),
            ]);

            $trip->update([
                'status' => 'incident',
                'current_location_lat' => $lat,
                'current_location_lng' => $lng,
                'last_gps_update_at' => now(),
            ]);

            $trip->vehicle?->update([
                'status' => 'out_of_service',
                'maintenance_lockout' => true,
                'maintenance_lockout_reason' => ucfirst($data['incident_type']).' incident reported by driver.',
            ]);

            $this->tripHistory($trip, 'incident', 'SOS incident reported by driver: '.$data['message']);
        });

        return back()->with('success', 'SOS sent. Dispatcher and owner can review the incident now.');
    }

    public function completeB2BDelivery(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless($trip->status === 'arrived', 422, 'Mark arrival before capturing delivery proof.');

        $data = $request->validate([
            'signed_by_name' => ['required', 'string', 'max:255'],
            'signed_by_phone' => ['nullable', 'string', 'max:50'],
            'signed_by_id_type' => ['nullable', Rule::in(['national_id', 'passport', 'drivers_license', 'employee_id'])],
            'signed_by_id_number' => ['nullable', 'string', 'max:100'],
            'signature_svg' => ['nullable', 'string'],
            'delivery_photo_url' => ['nullable', 'image', 'max:5120'],
            'seal_photo_url' => ['nullable', 'image', 'max:5120'],
            'cargo_photo_url' => ['nullable', 'image', 'max:5120'],
            'signer_photo_url' => ['nullable', 'image', 'max:5120'],
            'cargo_condition' => ['required', Rule::in(['excellent', 'good', 'damaged', 'missing_items'])],
            'damage_description' => ['nullable', 'string'],
            'gps_lat' => ['nullable', 'numeric'],
            'gps_lng' => ['nullable', 'numeric'],
            'gps_accuracy' => ['nullable', 'numeric'],
            'delivery_location_name' => ['nullable', 'string', 'max:255'],
            'ending_odometer' => ['nullable', 'numeric', 'min:0'],
            'fuel_consumed_liters' => ['nullable', 'numeric', 'min:0'],
        ]);

        foreach (['delivery_photo_url', 'seal_photo_url', 'cargo_photo_url', 'signer_photo_url'] as $field) {
            $data[$field] = $this->storeUploadedPhoto($request, $field, 'driver/deliveries');
        }

        DB::transaction(function () use ($trip, $data) {
            $pod = ProofOfDelivery::firstOrNew(['entity_type' => 'trip', 'entity_id' => $trip->id]);
            if (!$pod->exists) {
                $pod->id = (string) Str::uuid();
            }
            $pod->fill($data + [
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'delivery_type' => 'driver_to_customer',
                'id_verified_by' => $this->driver()->name,
                'id_verification_method' => 'manual_entry',
                'delivered_at' => now(),
                'synced_at' => now(),
                'captured_by' => auth()->id(),
                'verified_by' => auth()->id(),
            ])->save();

            $updates = [
                'status' => 'delivered',
                'actual_arrival' => now(),
                'ending_odometer' => $data['ending_odometer'] ?? $trip->ending_odometer,
                'fuel_consumed_liters' => $data['fuel_consumed_liters'] ?? $trip->fuel_consumed_liters,
                'current_location_lat' => $data['gps_lat'] ?? $trip->current_location_lat,
                'current_location_lng' => $data['gps_lng'] ?? $trip->current_location_lng,
                'last_gps_update_at' => now(),
            ];
            if (!empty($updates['ending_odometer']) && $trip->starting_odometer !== null) {
                $updates['actual_distance_km'] = max(0, (float) $updates['ending_odometer'] - (float) $trip->starting_odometer);
            }
            $trip->update($updates);
            $trip->consignments()->where('cargo_owner_type', 'enterprise')->update(['status' => 'delivered']);
            $this->markTripStop($trip, 'dropoff', 'completed', now());
            $this->updateVehicleOperationalLocation($trip, $trip->destination_location, 'delivery_completed');
            $this->createDeliveryInvoice($trip);
            $this->tripHistory($trip, 'delivered', 'Enterprise direct delivery ePOD captured by driver.');
        });

        $this->notifyEnterpriseDelivery($trip, $data);

        return back()->with('success', 'Delivery completed and ePOD captured.');
    }

    public function completeBranchDropOff(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless($trip->status === 'arrived', 422, 'Mark arrival before capturing branch drop-off proof.');

        $data = $request->validate([
            'signed_by_name' => ['required', 'string', 'max:255'],
            'signed_by_phone' => ['nullable', 'string', 'max:50'],
            'signature_svg' => ['nullable', 'string'],
            'delivery_photo_url' => ['nullable', 'image', 'max:5120'],
            'cargo_photo_url' => ['nullable', 'image', 'max:5120'],
            'cargo_condition' => ['required', Rule::in(['excellent', 'good', 'damaged', 'missing_items'])],
            'damage_description' => ['nullable', 'string'],
            'gps_lat' => ['nullable', 'numeric'],
            'gps_lng' => ['nullable', 'numeric'],
            'delivery_location_name' => ['nullable', 'string', 'max:255'],
        ]);

        foreach (['delivery_photo_url', 'cargo_photo_url'] as $field) {
            $data[$field] = $this->storeUploadedPhoto($request, $field, 'driver/branch-drop-offs');
        }

        DB::transaction(function () use ($trip, $data) {
            $trip->loadMissing('tenant');
            $companyName = $trip->tenant?->name ?: 'TruckFlow';

            $pod = ProofOfDelivery::firstOrNew(['entity_type' => 'trip', 'entity_id' => $trip->id]);
            if (!$pod->exists) {
                $pod->id = (string) Str::uuid();
            }
            $pod->fill($data + [
                'tenant_id' => $trip->tenant_id,
                'trip_id' => $trip->id,
                'delivery_type' => 'driver_to_branch',
                'id_verified_by' => $this->driver()->name,
                'id_verification_method' => 'manual_entry',
                'delivered_at' => now(),
                'synced_at' => now(),
                'captured_by' => auth()->id(),
                'verified_by' => auth()->id(),
            ])->save();

            $trip->update([
                'status' => 'delivered',
                'actual_arrival' => now(),
                'current_location_lat' => $data['gps_lat'] ?? $trip->current_location_lat,
                'current_location_lng' => $data['gps_lng'] ?? $trip->current_location_lng,
                'last_gps_update_at' => now(),
            ]);

            foreach (\App\Models\Waybill::where('tenant_id', $trip->tenant_id)->where('trip_id', $trip->id)->get() as $waybill) {
                $fromStatus = $waybill->status;
                if (!$waybill->collection_otp) {
                    $waybill->update([
                        'collection_otp' => str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT),
                        'collection_otp_expires_at' => now()->addDays(14),
                    ]);
                }
                $waybill->update(['status' => 'arrived', 'arrived_at' => now()]);
                $waybill->consignment?->update(['status' => 'arrived']);
                \App\Models\WaybillStatusHistory::create([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $trip->tenant_id,
                    'waybill_id' => $waybill->id,
                    'from_status' => $fromStatus,
                    'to_status' => 'arrived',
                    'notes' => 'Driver branch drop-off completed. Awaiting customer pickup.',
                    'changed_by' => auth()->id(),
                ]);
                app(SmsService::class)->send(
                    $waybill->consignee_phone,
                    "{$companyName}: Package {$waybill->tracking_number} has arrived at {$waybill->destination_location}. Collection OTP: {$waybill->collection_otp}",
                    ['purpose' => 'driver_branch_dropoff_arrival', 'waybill_id' => $waybill->id, 'trip_id' => $trip->id]
                );
            }

            $trip->consignments()->where('cargo_owner_type', 'individual')->where('status', '!=', 'delivered')->update(['status' => 'arrived']);
            $this->markTripStop($trip, 'dropoff', 'completed', now());
            $this->updateVehicleOperationalLocation($trip, $trip->destination_location, 'branch_dropoff_completed');
            $this->tripHistory($trip, 'delivered', 'LTL branch drop-off completed by driver.');
        });

        return back()->with('success', 'Branch drop-off completed. Packages are ready for front desk pickup processing.');
    }

    public function endTrip(Request $request, Trip $trip): RedirectResponse
    {
        $this->ensureTrip($trip);
        abort_unless(
            $trip->status === 'delivered' || (in_array($trip->trip_type, ['reposition', 'return_empty'], true) && $trip->status === 'arrived'),
            422,
            'This trip cannot be ended yet.'
        );

        $data = $request->validate([
            'ending_odometer' => ['required', 'numeric', 'min:0'],
            'fuel_consumed_liters' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($trip, $data) {
            $updates = [
                'status' => 'completed',
                'actual_arrival' => $trip->actual_arrival ?: now(),
                'ending_odometer' => $data['ending_odometer'],
                'fuel_consumed_liters' => $data['fuel_consumed_liters'] ?? $trip->fuel_consumed_liters,
            ];
            if ($trip->starting_odometer !== null) {
                $updates['actual_distance_km'] = max(0, (float) $data['ending_odometer'] - (float) $trip->starting_odometer);
            }
            $trip->update($updates);
            $this->closeRemainingTripStops($trip);
            $trip->vehicle?->update([
                'status' => $trip->vehicle->maintenance_lockout ? 'maintenance' : 'available',
                'current_odometer_km' => $data['ending_odometer'],
                'current_location' => $trip->destination_location,
                'available_from' => now(),
                'location_source' => $trip->trip_type === 'reposition' || $trip->trip_type === 'return_empty' ? 'reposition_completed' : 'trip_completed',
            ]);
            $trip->driver?->update(['availability_status' => 'available']);
            DriverVehicleAssignment::where('trip_id', $trip->id)->whereNull('unassigned_at')->update([
                'unassigned_at' => now(),
                'unassigned_by' => auth()->id(),
                'unassigned_reason' => 'Trip completed by driver.',
            ]);
            $this->tripHistory($trip, 'completed', $data['notes'] ?? 'Trip ended by driver.');
        });

        return back()->with('success', 'Trip completed. Your expenses and reimbursement status will be handled by finance.');
    }

    private function driver(): Driver
    {
        abort_unless(auth()->user()?->role === 'driver', 403);

        $driver = auth()->user()?->driver;
        abort_unless($driver && $driver->tenant_id === auth()->user()->tenant_id, 403);

        return $driver;
    }

    private function ensureTrip(Trip $trip): void
    {
        abort_unless($trip->tenant_id === auth()->user()?->tenant_id && $trip->driver_id === $this->driver()->id, 404);
    }

    private function ensureTripStop(Trip $trip, TripStop $stop): void
    {
        abort_unless($stop->tenant_id === $trip->tenant_id && $stop->trip_id === $trip->id, 404);
    }

    private function tripHistory(Trip $trip, string $status, ?string $notes = null): void
    {
        TripStatusHistory::create([
            'id' => (string) Str::uuid(),
            'trip_id' => $trip->id,
            'status' => $status,
            'changed_by_driver_id' => $this->driver()->id,
            'source' => 'driver_app',
            'location_lat' => $trip->current_location_lat,
            'location_lng' => $trip->current_location_lng,
            'notes' => $notes,
        ]);
    }

    private function applyTripStopStatus(Trip $trip, TripStop $stop, string $status, ?string $notes = null, string $source = 'driver'): void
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
                'status' => $trip->status === 'planned' ? 'in_transit' : $trip->status,
                'actual_departure' => $trip->actual_departure ?: now(),
            ]);
        }

        $this->tripHistory($trip, $trip->status, $notePrefix.' '.$stop->location.'.'.($notes ? ' '.$notes : ''));
    }

    private function closeRemainingTripStops(Trip $trip): void
    {
        $stops = $trip->stops()->orderBy('stop_order')->get();
        $lastOrder = (int) $stops->max('stop_order');

        $stops
            ->whereNotIn('status', ['completed', 'skipped'])
            ->each(function (TripStop $stop) use ($lastOrder) {
                $status = in_array((int) $stop->stop_order, [1, $lastOrder], true) ? 'completed' : 'skipped';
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

    private function completeStopsOnDestinationArrival(Trip $trip): void
    {
        $stops = $trip->stops()->orderBy('stop_order')->get();
        $lastOrder = (int) $stops->max('stop_order');

        $stops
            ->whereNotIn('status', ['completed', 'skipped'])
            ->each(function (TripStop $stop) use ($lastOrder) {
                $isFinalStop = (int) $stop->stop_order === $lastOrder;
                $status = $isFinalStop ? 'completed' : 'skipped';
                $timestamp = now();

                $stop->update([
                    'status' => $status,
                    'actual_arrival_at' => $isFinalStop ? ($stop->actual_arrival_at ?: $timestamp) : $stop->actual_arrival_at,
                    'completed_at' => $stop->completed_at ?: $timestamp,
                    'notes' => trim(collect([
                        $stop->notes,
                        $isFinalStop
                            ? 'Completed automatically when the driver arrived at the destination.'
                            : 'Bypassed automatically when the driver arrived at the destination.',
                    ])->filter()->implode("\n")),
                ]);
            });
    }

    private function markTripStop(Trip $trip, string $type, string $status, $time = null): void
    {
        $stop = $type === 'dropoff'
            ? $trip->stops()->where('stop_type', 'dropoff')->orderByDesc('stop_order')->first()
            : $trip->stops()->where('stop_type', $type)->orderBy('stop_order')->first();

        if (! $stop) {
            return;
        }

        $timestamp = $time ?: now();
        $stop->update([
            'status' => $status,
            'actual_arrival_at' => in_array($status, ['arrived', 'completed'], true) ? ($stop->actual_arrival_at ?: $timestamp) : $stop->actual_arrival_at,
            'completed_at' => $status === 'completed' ? $timestamp : $stop->completed_at,
        ]);
    }

    private function updateVehicleOperationalLocation(Trip $trip, ?string $location, string $source, $availableFrom = null): void
    {
        if (! $trip->vehicle || blank($location)) {
            return;
        }

        $trip->vehicle->update([
            'current_location' => trim((string) $location),
            'available_from' => $availableFrom ?: now(),
            'location_source' => $source,
        ]);
    }

    private function createDeliveryInvoice(Trip $trip): void
    {
        $trip->loadMissing('shipmentOrder.customer');
        $shipment = $trip->shipmentOrder;
        if (!$shipment || $shipment->invoices()->exists()) {
            return;
        }

        $subtotal = (float) ($shipment->final_amount ?: $shipment->quoted_amount ?: 0);
        if ($subtotal <= 0) {
            return;
        }

        $terms = (int) ($shipment->customer?->payment_terms_days ?? 14);
        Invoice::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $shipment->tenant_id,
            'invoice_number' => $this->nextInvoiceNumber($shipment->tenant_id),
            'shipment_order_id' => $shipment->id,
            'customer_id' => $shipment->customer_id,
            'issue_date' => now()->toDateString(),
            'due_date' => now()->addDays(max(0, $terms))->toDateString(),
            'subtotal' => $subtotal,
            'tax_amount' => 0,
            'total_amount' => $subtotal,
            'currency' => $shipment->currency ?? 'TZS',
            'status' => 'sent',
            'sent_at' => now(),
            'created_by' => auth()->id(),
        ]);
    }

    private function notifyEnterpriseArrival(Trip $trip): void
    {
        $trip->loadMissing([
            'tenant',
            'shipmentOrder.customer',
            'consignments.enterprise',
            'consignments.shipmentOrder.customer',
        ]);

        $shipment = $trip->shipmentOrder ?: $trip->consignments->first()?->shipmentOrder;
        $reference = $shipment?->order_number ?: $trip->trip_number;
        $companyName = $trip->tenant?->name ?: 'TruckFlow';
        $trackingUrl = $shipment ? route('tracking.form', ['identifier' => $shipment->order_number]) : route('tracking.form');
        $message = "{$companyName}: Shipment {$reference} has arrived at {$trip->destination_location}. Delivery proof will be captured shortly. Track: {$trackingUrl}";

        foreach ($this->enterpriseNotificationRecipients($trip) as $phone) {
            app(SmsService::class)->send($phone, $message, [
                'purpose' => 'enterprise_trip_arrival',
                'trip_id' => $trip->id,
                'shipment_order_id' => $shipment?->id,
            ]);
        }
    }

    private function notifyEnterpriseDelivery(Trip $trip, array $podData): void
    {
        $trip->loadMissing([
            'tenant',
            'shipmentOrder.customer',
            'consignments.enterprise',
            'consignments.shipmentOrder.customer',
        ]);

        $shipment = $trip->shipmentOrder ?: $trip->consignments->first()?->shipmentOrder;
        $reference = $shipment?->order_number ?: $trip->trip_number;
        $companyName = $trip->tenant?->name ?: 'TruckFlow';
        $signedBy = $podData['signed_by_name'] ?? 'receiver';
        $trackingUrl = $shipment ? route('tracking.form', ['identifier' => $shipment->order_number]) : route('tracking.form');
        $message = "{$companyName}: Shipment {$reference} was delivered successfully and signed by {$signedBy}. Track: {$trackingUrl}";

        $phones = $this->enterpriseNotificationRecipients($trip);
        if (!empty($podData['signed_by_phone'])) {
            $phones[] = $podData['signed_by_phone'];
        }

        foreach (array_values(array_unique(array_filter($phones))) as $phone) {
            app(SmsService::class)->send($phone, $message, [
                'purpose' => 'enterprise_delivery_confirmation',
                'trip_id' => $trip->id,
                'shipment_order_id' => $shipment?->id,
            ]);
        }
    }

    private function enterpriseNotificationRecipients(Trip $trip): array
    {
        return $trip->consignments
            ->filter(fn ($consignment) => $consignment->cargo_owner_type === 'enterprise')
            ->flatMap(fn ($consignment) => [
                $consignment->enterprise?->phone,
                $consignment->shipmentOrder?->customer?->phone,
                $consignment->consignee_phone,
            ])
            ->push($trip->shipmentOrder?->customer?->phone)
            ->filter()
            ->map(fn ($phone) => trim((string) $phone))
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    private function nextInvoiceNumber(string $tenantId): string
    {
        return TenantReference::make('INV', Invoice::where('tenant_id', $tenantId)->whereDate('created_at', today())->count() + 1, $tenantId);
    }

    private function booleanGroup(array $values): array
    {
        return collect($values)->map(fn ($value) => (bool) $value)->all();
    }

    private function storeUploadedPhoto(Request $request, string $field, string $directory): ?string
    {
        if (! $request->hasFile($field)) {
            return null;
        }

        return 'storage/'.$request->file($field)->store($directory, 'public');
    }

    private function storeUploadedPhotos(Request $request, string $field, string $directory): array
    {
        return collect($request->file($field, []))
            ->filter()
            ->map(fn ($file) => 'storage/'.$file->store($directory, 'public'))
            ->values()
            ->all();
    }

    private function storePhotoGroup(Request $request, string $field, string $directory): array
    {
        return collect($request->file($field, []))
            ->mapWithKeys(fn ($file, $key) => [$key => 'storage/'.$file->store($directory, 'public')])
            ->all();
    }

    private function expensePolicy(): array
    {
        $tenant = $this->driver()->tenant;
        $policy = $tenant?->settings['expense_policy'] ?? [];
        $customCategories = collect($tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(fn ($category) => [$category['key'] => array_merge($category, ['custom' => true])])
            ->all();

        return collect($this->defaultExpensePolicy() + $customCategories)
            ->except(['tyres', 'insurance', 'road_license', 'permits', 'partner_fuel_invoice'])
            ->map(fn (array $defaults, string $category) => array_merge($defaults, $policy[$category] ?? []))
            ->all();
    }

    private function defaultExpensePolicy(): array
    {
        return Expense::defaultExpensePolicy();
    }

    private function expenseDescription(array $data, array $policy): ?string
    {
        $lines = [
            'Method: '.ucwords(str_replace('_', ' ', $policy['method'] ?? 'cash')),
            'Approval: '.ucfirst($policy['approval'] ?? 'dispatcher'),
        ];

        if (filled($data['partner_station'] ?? null)) {
            $lines[] = 'Station: '.$data['partner_station'];
        }

        if (filled($data['fuel_liters'] ?? null)) {
            $lines[] = 'Fuel liters: '.$data['fuel_liters'];
        }

        if (filled($data['odometer_km'] ?? null)) {
            $lines[] = 'Odometer: '.$data['odometer_km'].' km';
        }

        if (filled($data['description'] ?? null)) {
            $lines[] = '';
            $lines[] = trim($data['description']);
        }

        return trim(implode("\n", $lines));
    }
}
