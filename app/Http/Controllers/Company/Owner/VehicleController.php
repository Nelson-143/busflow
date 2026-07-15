<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\TripExceptionReport;
use App\Models\Vehicle;
use App\Models\VehicleAsset;
use App\Models\VehicleAssetEvent;
use App\Models\VehicleDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class VehicleController extends Controller
{
    public function index(Request $request): View
    {
        $vehicles = Vehicle::with(['trailer', 'towingVehicles', 'currentDriver.driver', 'currentDriver.vehicle'])
            ->withCount('assets')
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('registration_number', 'like', '%'.$request->search.'%')
                    ->orWhere('make', 'like', '%'.$request->search.'%')
                    ->orWhere('model', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('company.owner.vehicles.index', compact('vehicles'));
    }

    public function create(): View
    {
        return view('company.owner.vehicles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateVehicle($request);
        $trailerData = $data['trailer'] ?? [];
        unset($data['trailer']);
        if (($data['type'] ?? null) === 'trailer') {
            $data['trailer_vehicle_id'] = null;
        }
        $assets = $data['assets'] ?? [];
        $documents = $data['documents'] ?? [];
        unset($data['assets'], $data['documents'], $data['image']);
        if (filled($data['current_location'] ?? null)) {
            $data['location_source'] = 'manual_setup';
            $data['home_base'] = $data['home_base'] ?: $data['current_location'];
            $data['available_from'] = $data['available_from'] ?? now();
        }
        $data['last_service_odometer'] = $data['last_service_odometer'] ?? $data['current_odometer_km'];
        $data['next_service_odometer'] = $data['next_service_odometer'] ?? ((float) $data['last_service_odometer'] + (int) $data['service_interval_km']);

        if ($request->hasFile('image')) {
            $data['image_url'] = $request->file('image')->store('vehicles', 'public');
        }

        $vehicle = DB::transaction(function () use ($data, $assets, $documents, $request, $trailerData) {
            $vehicle = Vehicle::create($data + [
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'created_by' => auth()->id(),
            ]);
            $this->syncInlineTrailer($vehicle, $trailerData);
            $this->storeAssets($vehicle, $assets);
            $this->storeInitialDocuments($vehicle, $documents, $request);

            return $vehicle;
        });

        return redirect()->route('owner.vehicles.show', $vehicle)->with('success', 'Vehicle added to the fleet.');
    }

    public function show(Vehicle $vehicle): View
    {
        $this->ensureTenant($vehicle);
        $vehicle->load([
            'assets' => fn ($query) => $query->orderBy('category')->orderBy('position'),
            'documents' => fn ($query) => $query->orderByRaw('expiry_date IS NULL')->orderBy('expiry_date'),
            'trailer',
            'towingVehicles',
            'currentDriver.driver',
            'currentDriver.vehicle',
            'currentDriver.trip',
            'maintenanceLogs' => fn ($query) => $query
                ->with(['expenses' => fn ($expenseQuery) => $expenseQuery->with(['tenant', 'createdBy', 'approvedBy'])])
                ->latest()
                ->limit(10),
            'installedParts.sparePart',
            'expenses' => fn ($query) => $query
                ->with(['tenant', 'createdBy', 'approvedBy', 'trip', 'maintenanceLog'])
                ->latest('expense_date')
                ->limit(10),
            'trips' => fn ($query) => $query
                ->with([
                    'driver',
                    'shipmentOrder.customer',
                    'shipmentOrder.invoices.payments',
                    'shipmentOrder.trips',
                    'financials',
                    'expenses' => fn ($expenseQuery) => $expenseQuery->with(['tenant', 'createdBy', 'approvedBy']),
                ])
                ->latest()
                ->limit(12),
        ]);

        $operationVehicleIds = collect([$vehicle->id])
            ->merge($vehicle->type === 'trailer' ? $vehicle->towingVehicles->pluck('id') : [])
            ->filter()
            ->unique()
            ->values();

        $allTrips = Vehicle::query()
            ->whereIn('id', $operationVehicleIds)
            ->with(['trips' => function ($query) {
                $query
                    ->with([
                        'driver',
                        'shipmentOrder.customer',
                        'shipmentOrder.invoices.payments',
                        'shipmentOrder.trips',
                        'financials',
                        'expenses' => fn ($expenseQuery) => $expenseQuery->with(['tenant', 'createdBy', 'approvedBy']),
                    ])
                    ->latest();
            }])
            ->get()
            ->flatMap->trips;

        $allTrips = $allTrips->values();

        $activeTrip = $allTrips->first(fn ($trip) => ! in_array($trip->status, ['delivered', 'completed', 'cancelled'], true));
        $vehicleExpensesQuery = Expense::where('tenant_id', $this->tenantId())
            ->where(function ($query) use ($operationVehicleIds) {
                $query->whereIn('vehicle_id', $operationVehicleIds)
                    ->orWhereHas('trip', fn ($trip) => $trip->whereIn('vehicle_id', $operationVehicleIds));
            });
        $approvedExpenses = (clone $vehicleExpensesQuery)->whereIn('status', ['approved', 'reimbursed'])->sum('amount');
        $pendingExpenses = (clone $vehicleExpensesQuery)->where('status', 'pending')->sum('amount');
        $revenue = $allTrips->sum(fn ($trip) => $this->tripRevenue($trip));
        $distance = $allTrips->sum(fn ($trip) => (float) ($trip->actual_distance_km ?: $trip->route_distance_km ?: 0));
        $completedTrips = $allTrips->whereIn('status', ['delivered', 'completed'])->count();
        $activeTrips = $allTrips->whereNotIn('status', ['delivered', 'completed', 'cancelled'])->count();
        $recentTripFinancials = $allTrips
            ->whereIn('status', ['delivered', 'completed'])
            ->sortByDesc(fn ($trip) => $trip->actual_arrival ?: $trip->planned_arrival ?: $trip->created_at)
            ->take(8)
            ->map(function ($trip) {
                $tripRevenue = $this->tripRevenue($trip);
                $tripExpenses = (float) $trip->expenses
                    ->whereIn('status', ['approved', 'reimbursed'])
                    ->sum('amount');

                return [
                    'trip' => $trip,
                    'revenue' => $tripRevenue,
                    'expenses' => $tripExpenses,
                    'profit' => $tripRevenue - $tripExpenses,
                ];
            })
            ->values();
        $recordTrips = $allTrips->take(12)->values();

        $incidents = TripExceptionReport::where('tenant_id', $this->tenantId())
            ->whereHas('trip', fn ($query) => $query->whereIn('vehicle_id', $operationVehicleIds))
            ->latest()
            ->limit(5)
            ->get();

        $vehicleStats = [
            'trips' => $allTrips->count(),
            'completed_trips' => $completedTrips,
            'active_trips' => $activeTrips,
            'incidents' => TripExceptionReport::where('tenant_id', $this->tenantId())->whereHas('trip', fn ($query) => $query->whereIn('vehicle_id', $operationVehicleIds))->count(),
            'maintenance_jobs' => $vehicle->maintenanceLogs()->count(),
            'tyres_changed' => $vehicle->installedParts->where('sparePart.category', 'tyre')->sum('quantity'),
            'revenue' => $revenue,
            'expenses' => (float) $approvedExpenses,
            'pending_expenses' => (float) $pendingExpenses,
            'profit' => $revenue - (float) $approvedExpenses,
            'distance' => $distance,
            'avg_revenue_per_trip' => $allTrips->count() ? $revenue / $allTrips->count() : 0,
            'avg_cost_per_km' => $distance > 0 ? (float) $approvedExpenses / $distance : 0,
        ];

        return view('company.owner.vehicles.show', compact('vehicle', 'incidents', 'vehicleStats', 'activeTrip', 'recentTripFinancials', 'recordTrips', 'operationVehicleIds'));
    }

    public function edit(Vehicle $vehicle): View
    {
        $this->ensureTenant($vehicle);
        $vehicle->load('assets', 'trailer');

        return view('company.owner.vehicles.edit', compact('vehicle'));
    }

    public function update(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->ensureTenant($vehicle);
        $data = $this->validateVehicle($request, $vehicle);
        $trailerData = $data['trailer'] ?? [];
        $detachTrailer = (bool) ($data['detach_trailer'] ?? false);
        unset($data['trailer'], $data['detach_trailer']);
        if (($data['type'] ?? null) === 'trailer') {
            $data['trailer_vehicle_id'] = null;
        }
        $assets = $data['assets'] ?? [];
        $documents = $data['documents'] ?? [];
        unset($data['assets'], $data['documents'], $data['image']);
        if (filled($data['current_location'] ?? null) && $data['current_location'] !== $vehicle->current_location) {
            $data['location_source'] = 'manual_update';
            $data['available_from'] = $data['available_from'] ?? now();
        }
        $data['last_service_odometer'] = $data['last_service_odometer'] ?? $vehicle->last_service_odometer ?? $data['current_odometer_km'];
        $data['next_service_odometer'] = $data['next_service_odometer'] ?? ((float) $data['last_service_odometer'] + (int) $data['service_interval_km']);

        if ($request->hasFile('image')) {
            if ($vehicle->image_url) {
                Storage::disk('public')->delete($vehicle->image_url);
            }
            $data['image_url'] = $request->file('image')->store('vehicles', 'public');
        }

        DB::transaction(function () use ($vehicle, $data, $assets, $documents, $request, $trailerData, $detachTrailer) {
            $vehicle->update($data);
            if ($detachTrailer) {
                $vehicle->update(['trailer_vehicle_id' => null]);
            } else {
                $this->syncInlineTrailer($vehicle, $trailerData);
            }
            $this->storeAssets($vehicle, $assets);
            $this->storeInitialDocuments($vehicle, $documents, $request);
        });

        return redirect()->route('owner.vehicles.show', $vehicle)->with('success', 'Vehicle details updated.');
    }

    public function destroy(Vehicle $vehicle): RedirectResponse
    {
        $this->ensureTenant($vehicle);
        $vehicle->delete();

        return redirect()->route('owner.vehicles.index')->with('success', 'Vehicle retired from the active fleet.');
    }

    public function storeDocument(Request $request, Vehicle $vehicle): RedirectResponse
    {
        $this->ensureTenant($vehicle);

        $data = $request->validate([
            'type' => ['required', 'string', 'max:100'],
            'document_name' => ['nullable', 'string', 'max:150'],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'issue_date' => ['nullable', 'date'],
            'expiry_date' => ['nullable', 'date'],
            'reminder_days_before_expiry' => ['nullable', 'integer', 'min:1', 'max:365'],
        ]);

        $safeType = Str::of($data['type'])->lower()->replaceMatches('/[^a-z0-9_\- ]/', '')->replace(' ', '_')->limit(100, '')->toString();

        VehicleDocument::create([
            'id' => (string) Str::uuid(),
            'vehicle_id' => $vehicle->id,
            'type' => $safeType ?: 'document',
            'document_name' => $data['document_name'] ?: ucwords(str_replace('_', ' ', $safeType ?: 'Document')),
            'file_url' => $request->file('document')->store('vehicles/documents', 'public'),
            'issue_date' => $data['issue_date'] ?? null,
            'expiry_date' => $data['expiry_date'] ?? null,
            'reminder_days_before_expiry' => $data['reminder_days_before_expiry'] ?? 30,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Vehicle document added.');
    }

    private function validateVehicle(Request $request, ?Vehicle $vehicle = null): array
    {
        $tenantId = $this->tenantId();

        return $request->validate([
            'registration_number' => ['required', 'string', 'max:50', Rule::unique('vehicles')->where('tenant_id', $tenantId)->ignore($vehicle?->id)],
            'chassis_number' => ['nullable', 'string', 'max:100', Rule::unique('vehicles')->where('tenant_id', $tenantId)->ignore($vehicle?->id)],
            'image' => ['nullable', 'image', 'max:3072'],
            'type' => ['required', Rule::in(['truck', 'trailer', 'van', 'motorcycle', 'tanker'])],
            'trailer_vehicle_id' => ['nullable', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $tenantId)->where('type', 'trailer')->where('status', '!=', 'retired'))],
            'detach_trailer' => ['nullable', 'boolean'],
            'trailer' => ['nullable', 'array'],
            'trailer.registration_number' => ['nullable', 'string', 'max:50', Rule::unique('vehicles', 'registration_number')->where('tenant_id', $tenantId)->ignore($vehicle?->trailer_vehicle_id)],
            'trailer.chassis_number' => ['nullable', 'string', 'max:100', Rule::unique('vehicles', 'chassis_number')->where('tenant_id', $tenantId)->ignore($vehicle?->trailer_vehicle_id)],
            'trailer.make' => ['nullable', 'string', 'max:100'],
            'trailer.model' => ['nullable', 'string', 'max:100'],
            'trailer.color' => ['nullable', 'string', 'max:50'],
            'trailer.year' => ['nullable', 'integer', 'min:1950', 'max:'.(now()->year + 1)],
            'trailer.capacity_kg' => ['nullable', 'numeric', 'min:0'],
            'trailer.tire_capacity' => ['nullable', 'integer', 'min:2', 'max:40'],
            'trailer.registration_expiry' => ['nullable', 'date'],
            'trailer.next_maintenance_at' => ['nullable', 'date'],
            'make' => ['nullable', 'string', 'max:100'],
            'model' => ['nullable', 'string', 'max:100'],
            'color' => ['nullable', 'string', 'max:50'],
            'year' => ['nullable', 'integer', 'min:1950', 'max:'.(now()->year + 1)],
            'capacity_kg' => ['nullable', 'numeric', 'min:0'],
            'tire_capacity' => ['required', 'integer', 'min:2', 'max:40'],
            'fuel_type' => ['required', Rule::in(['diesel', 'petrol', 'electric'])],
            'fuel_capacity_liters' => ['nullable', 'numeric', 'min:0'],
            'status' => ['required', Rule::in(['available', 'in_use', 'out_of_service', 'maintenance', 'retired'])],
            'ownership_type' => ['required', Rule::in(['owned', 'leased', 'contracted'])],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'acquired_at' => ['nullable', 'date'],
            'current_odometer_km' => ['required', 'numeric', 'min:0'],
            'current_location' => ['nullable', 'string', 'max:255'],
            'available_from' => ['nullable', 'date'],
            'home_base' => ['nullable', 'string', 'max:255'],
            'last_service_odometer' => ['nullable', 'numeric', 'min:0'],
            'service_interval_km' => ['required', 'integer', 'min:500', 'max:200000'],
            'next_service_odometer' => ['nullable', 'numeric', 'min:0'],
            'gps_device_id' => ['nullable', 'string', 'max:100'],
            'insurance_expiry' => ['nullable', 'date'],
            'registration_expiry' => ['nullable', 'date'],
            'next_maintenance_at' => ['nullable', 'date'],
            'documents' => ['nullable', 'array'],
            'documents.*.type' => ['nullable', 'string', 'max:100'],
            'documents.*.document_name' => ['nullable', 'string', 'max:150'],
            'documents.*.issue_date' => ['nullable', 'date'],
            'documents.*.expiry_date' => ['nullable', 'date'],
            'documents.*.reminder_days_before_expiry' => ['nullable', 'integer', 'min:1', 'max:365'],
            'documents.*.file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'assets' => ['nullable', 'array'],
            'assets.*.category' => ['required_with:assets.*.name', Rule::in(['tire', 'battery', 'safety_equipment', 'accessory', 'spare_part'])],
            'assets.*.name' => ['nullable', 'string', 'max:150'],
            'assets.*.serial_number' => ['nullable', 'string', 'max:100'],
            'assets.*.position' => ['nullable', 'string', 'max:50'],
            'assets.*.condition' => ['nullable', Rule::in(['new', 'good', 'fair', 'replace'])],
            'assets.*.installed_odometer_km' => ['nullable', 'numeric', 'min:0'],
            'assets.*.expected_lifespan_km' => ['nullable', 'numeric', 'min:0'],
            'assets.*.expected_lifespan_months' => ['nullable', 'integer', 'min:0'],
            'assets.*.purchase_price' => ['nullable', 'numeric', 'min:0'],
        ]);
    }

    private function storeAssets(Vehicle $vehicle, array $assets): void
    {
        foreach ($assets as $asset) {
            if (empty($asset['name'])) {
                continue;
            }
            $createdAsset = VehicleAsset::create($asset + [
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'vehicle_id' => $vehicle->id,
                'created_by' => auth()->id(),
            ]);
            VehicleAssetEvent::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'vehicle_asset_id' => $createdAsset->id,
                'event_type' => 'installed',
                'odometer_km' => $createdAsset->installed_odometer_km ?? $vehicle->current_odometer_km,
                'created_by' => auth()->id(),
            ]);
        }
    }

    private function storeInitialDocuments(Vehicle $vehicle, array $documents, Request $request): void
    {
        foreach ($documents as $index => $document) {
            if (!$request->hasFile("documents.$index.file")) {
                continue;
            }

            $safeType = Str::of($document['type'] ?? 'document')
                ->lower()
                ->replaceMatches('/[^a-z0-9_\- ]/', '')
                ->replace(' ', '_')
                ->limit(100, '')
                ->toString();

            VehicleDocument::create([
                'id' => (string) Str::uuid(),
                'vehicle_id' => $vehicle->id,
                'type' => $safeType ?: 'document',
                'document_name' => filled($document['document_name'] ?? null)
                    ? $document['document_name']
                    : ucwords(str_replace('_', ' ', $safeType ?: 'Document')),
                'file_url' => $request->file("documents.$index.file")->store('vehicles/documents', 'public'),
                'issue_date' => $document['issue_date'] ?? null,
                'expiry_date' => $document['expiry_date'] ?? null,
                'reminder_days_before_expiry' => $document['reminder_days_before_expiry'] ?? 30,
                'created_by' => auth()->id(),
            ]);
        }
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);

        return auth()->user()->tenant_id;
    }

    private function syncInlineTrailer(Vehicle $vehicle, array $trailerData): void
    {
        if ($vehicle->type === 'trailer' || blank($trailerData['registration_number'] ?? null)) {
            return;
        }

        $trailer = $vehicle->trailer ?: new Vehicle([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'type' => 'trailer',
            'status' => 'available',
            'ownership_type' => $vehicle->ownership_type,
            'fuel_type' => $vehicle->fuel_type ?: 'diesel',
            'fuel_capacity_liters' => 0,
            'current_odometer_km' => $vehicle->current_odometer_km ?: 0,
            'last_service_odometer' => $vehicle->current_odometer_km ?: 0,
            'service_interval_km' => $vehicle->service_interval_km ?: 10000,
            'created_by' => auth()->id(),
        ]);

        $trailer->fill([
            'registration_number' => $trailerData['registration_number'],
            'chassis_number' => $trailerData['chassis_number'] ?? null,
            'make' => $trailerData['make'] ?? null,
            'model' => $trailerData['model'] ?? null,
            'color' => $trailerData['color'] ?? null,
            'year' => $trailerData['year'] ?? null,
            'capacity_kg' => $trailerData['capacity_kg'] ?? null,
            'tire_capacity' => $trailerData['tire_capacity'] ?? 8,
            'registration_expiry' => $trailerData['registration_expiry'] ?? null,
            'next_maintenance_at' => $trailerData['next_maintenance_at'] ?? null,
            'current_location' => $vehicle->current_location,
            'home_base' => $vehicle->home_base,
            'available_from' => $vehicle->available_from,
            'location_source' => $vehicle->location_source ?: 'attached_vehicle',
        ]);

        $trailer->next_service_odometer = $trailer->next_service_odometer
            ?: ((float) $trailer->last_service_odometer + (int) $trailer->service_interval_km);
        $trailer->save();

        if ($vehicle->trailer_vehicle_id !== $trailer->id) {
            $vehicle->update(['trailer_vehicle_id' => $trailer->id]);
        }
    }

    private function ensureTenant(Vehicle $vehicle): void
    {
        abort_unless($vehicle->tenant_id === $this->tenantId(), 404);
    }

    private function tripRevenue($trip): float
    {
        if ($trip->financials?->allocated_revenue !== null) {
            return (float) $trip->financials->allocated_revenue;
        }

        if (in_array($trip->trip_type, ['reposition', 'return_empty'], true)) {
            return 0.0;
        }

        $shipment = $trip->shipmentOrder;
        if (! $shipment) {
            return 0;
        }

        $invoiceTotal = $shipment->invoices?->sum('total_amount') ?? 0;
        $revenueTripCount = $shipment->trips
            ? $shipment->trips->whereNotIn('trip_type', ['reposition', 'return_empty'])->count()
            : 1;

        return (float) ($invoiceTotal ?: ($shipment->final_amount ?: $shipment->quoted_amount ?: 0)) / max(1, $revenueTripCount);
    }
}
