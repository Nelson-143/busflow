<?php

namespace App\Http\Controllers\Company\FrontDesk;

use App\Http\Controllers\Controller;
use App\Models\CashDrawerReconciliation;
use App\Models\Customer;
use App\Models\Driver;
use App\Models\ParcelManifest;
use App\Models\ProofOfDelivery;
use App\Models\Vehicle;
use App\Models\Waybill;
use App\Models\WaybillStatusHistory;
use App\Services\SmsService;
use App\Support\TenantReference;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class FrontDeskController extends Controller
{
    public function dashboard(): View
    {
        return view('company.front-desk.dashboard', [
            'stats' => $this->todayStats(),
            'recentWaybills' => $this->waybillsBase()->latest()->limit(8)->get(),
            'openManifests' => $this->manifestsBase()->whereIn('status', ['open', 'loading'])->withCount('waybills')->latest()->limit(5)->get(),
        ]);
    }

    public function waybills(Request $request): View
    {
        $waybills = $this->waybillsBase()
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('tracking_number', 'like', '%'.$request->search.'%')
                    ->orWhere('barcode', 'like', '%'.$request->search.'%')
                    ->orWhere('shipper_phone', 'like', '%'.$request->search.'%')
                    ->orWhere('consignee_phone', 'like', '%'.$request->search.'%')
                    ->orWhere('consignee_name', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('company.front-desk.waybills.index', compact('waybills'));
    }

    public function createWaybill(): View
    {
        return view('company.front-desk.waybills.create', [
            'customers' => Customer::where('tenant_id', $this->tenantId())->orderBy('name')->get(),
            'routeOptions' => $this->routeOptions(),
        ]);
    }

    public function storeWaybill(Request $request): RedirectResponse
    {
        $data = $this->validatedWaybill($request);

        $waybill = Waybill::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'tracking_number' => $this->nextTrackingNumber($data['origin_location'], $data['destination_location']),
            'barcode' => 'TFB'.TenantReference::code($this->tenantId()).now()->format('YmdHis').random_int(100, 999),
            'collection_otp' => $this->collectionOtp(),
            'collection_otp_expires_at' => now()->addDays(14),
            'currency' => $this->tenantCurrency(),
            'payment_status' => $data['payment_method'] === 'credit_account' ? 'credit' : 'paid',
            'status' => 'received',
            'received_at' => now(),
            'created_by' => auth()->id(),
        ]);

        $this->sendWaybillNotifications($waybill);
        $this->recordStatus($waybill, null, 'received', 'Waybill created at front desk.');

        return redirect()->route('front-desk.waybills.show', $waybill)->with('success', 'Waybill created. Barcode label, receipt, and GRN are ready to print.');
    }

    public function showWaybill(Waybill $waybill): View
    {
        $this->ensureWaybill($waybill);
        $waybill->load(['customer', 'manifests', 'statusHistory.changedBy', 'unclaimedLogs.creator', 'storageFeeTransactions', 'proofOfDelivery.capturer']);

        return view('company.front-desk.waybills.show', compact('waybill'));
    }

    public function pickups(Request $request): View
    {
        $query = $this->waybillsBase()
            ->with(['proofOfDelivery', 'consignment.enterprise'])
            ->whereIn('status', ['arrived', 'out_for_delivery', 'unclaimed', 'reminded', 'escalated'])
            ->whereDoesntHave('proofOfDelivery', fn ($pod) => $pod->where('delivery_type', 'branch_to_customer'));

        return view('company.front-desk.pickups.index', [
            'waybills' => $query
                ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                    $query->where('tracking_number', 'like', '%'.$request->search.'%')
                        ->orWhere('barcode', 'like', '%'.$request->search.'%')
                        ->orWhere('consignee_phone', 'like', '%'.$request->search.'%')
                        ->orWhere('consignee_name', 'like', '%'.$request->search.'%');
                }))
                ->latest()
                ->paginate(12)
                ->withQueryString(),
            'completedToday' => ProofOfDelivery::where('tenant_id', $this->tenantId())
                ->where('delivery_type', 'branch_to_customer')
                ->whereDate('delivered_at', today())
                ->count(),
        ]);
    }

    public function pickup(Waybill $waybill): View
    {
        $this->ensureWaybill($waybill);
        abort_if($waybill->status === 'delivered', 422, 'This waybill is already delivered.');
        $waybill->load(['customer', 'proofOfDelivery', 'consignment.enterprise']);

        return view('company.front-desk.pickups.show', compact('waybill'));
    }

    public function completePickup(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_if($waybill->status === 'delivered', 422, 'This waybill is already delivered.');

        $data = $request->validate([
            'collection_otp' => ['required', 'string', 'max:12'],
            'signed_by_name' => ['required', 'string', 'max:255'],
            'signed_by_phone' => ['nullable', 'string', 'max:50'],
            'signed_by_id_type' => ['required', Rule::in(['national_id', 'passport', 'drivers_license', 'employee_id'])],
            'signed_by_id_number' => ['required', 'string', 'max:100'],
            'signature_svg' => ['nullable', 'string'],
            'delivery_photo_url' => ['nullable', 'string'],
            'signer_photo_url' => ['nullable', 'string'],
            'cargo_condition' => ['required', Rule::in(['excellent', 'good', 'damaged', 'missing_items'])],
            'damage_description' => ['nullable', 'string'],
            'gps_lat' => ['nullable', 'numeric'],
            'gps_lng' => ['nullable', 'numeric'],
            'delivery_location_name' => ['nullable', 'string', 'max:255'],
        ]);

        abort_unless($waybill->collection_otp && hash_equals((string) $waybill->collection_otp, (string) $data['collection_otp']), 422, 'The collection OTP does not match this waybill.');
        abort_if($waybill->collection_otp_expires_at && $waybill->collection_otp_expires_at->isPast(), 422, 'The collection OTP has expired. Ask a manager to reissue the release code.');

        DB::transaction(function () use ($waybill, $data) {
            $pod = ProofOfDelivery::firstOrNew(['entity_type' => 'waybill', 'entity_id' => $waybill->id]);
            if (!$pod->exists) {
                $pod->id = (string) Str::uuid();
            }
            $pod->fill($data + [
                'tenant_id' => $this->tenantId(),
                'trip_id' => $waybill->trip_id,
                'delivery_type' => 'branch_to_customer',
                'signed_by_phone' => $data['signed_by_phone'] ?? $waybill->consignee_phone,
                'id_verified_by' => auth()->user()->name,
                'id_verification_method' => 'manual_entry',
                'gps_accuracy' => null,
                'delivered_at' => now(),
                'synced_at' => now(),
                'captured_by' => auth()->id(),
                'verified_by' => auth()->id(),
            ])->save();

            $fromStatus = $waybill->status;
            $waybill->update(['status' => 'delivered', 'delivered_at' => now(), 'collection_otp_verified_at' => now()]);
            $waybill->consignment?->update(['status' => 'delivered']);
            $this->recordStatus($waybill, $fromStatus, 'delivered', 'Consignment pickup ePOD captured by front desk.');
            $companyName = auth()->user()->tenant?->name ?: 'TruckFlow';
            $this->sendSms($waybill->shipper_phone, "{$companyName}: Consignment {$waybill->tracking_number} has been delivered to {$waybill->consignee_name}.", ['purpose' => 'delivery_confirmation', 'waybill_id' => $waybill->id]);
            $this->sendSms($waybill->consignee_phone, "{$companyName}: You have collected package {$waybill->tracking_number}. Thank you.", ['purpose' => 'delivery_confirmation', 'waybill_id' => $waybill->id]);
        });

        return redirect()->route('front-desk.waybills.show', $waybill)->with('success', 'Pickup completed and ePOD captured.');
    }

    public function markArrived(Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_unless(in_array($waybill->status, ['dispatched', 'in_transit', 'out_for_delivery'], true), 422, 'Only dispatched packages can be scanned as arrived.');
        $this->ensureCollectionOtp($waybill);

        $fromStatus = $waybill->status;
        $waybill->update(['status' => 'arrived', 'arrived_at' => now()]);
        $waybill->consignment?->update(['status' => 'arrived']);
        $this->recordStatus($waybill, $fromStatus, 'arrived', 'Package scanned at destination branch. Receiver can now collect with OTP.');
        $companyName = auth()->user()->tenant?->name ?: 'TruckFlow';
        $this->sendSms($waybill->consignee_phone, "{$companyName}: Package {$waybill->tracking_number} has arrived at {$waybill->destination_location}. Collection OTP: {$waybill->collection_otp}", ['purpose' => 'arrival_collection_otp', 'waybill_id' => $waybill->id]);

        return back()->with('success', 'Package marked arrived and receiver pickup SMS sent.');
    }

    public function reissueCollectionOtp(Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_if($waybill->status === 'delivered', 422, 'Delivered waybills do not need a release code.');

        $waybill->update([
            'collection_otp' => $this->collectionOtp(),
            'collection_otp_expires_at' => now()->addDays(14),
            'collection_otp_verified_at' => null,
        ]);
        $this->sendSms($waybill->consignee_phone, "Collection OTP for {$waybill->tracking_number}: {$waybill->collection_otp}", ['purpose' => 'collection_otp_reissue', 'waybill_id' => $waybill->id]);

        return back()->with('success', 'Collection OTP reissued and receiver SMS sent.');
    }

    public function printWaybill(Waybill $waybill, string $mode): View
    {
        $this->ensureWaybill($waybill);
        abort_unless(in_array($mode, ['receipt', 'label', 'grn'], true), 404);

        $print = $this->printSettings();

        return view('company.front-desk.waybills.print-'.$mode, compact('waybill', 'print'));
    }

    public function editWaybill(Waybill $waybill): View
    {
        $this->ensureWaybill($waybill);
        abort_unless($waybill->can_edit_at_front_desk, 422, 'Dispatched waybills cannot be edited by the front desk.');

        return view('company.front-desk.waybills.edit', [
            'waybill' => $waybill,
            'customers' => Customer::where('tenant_id', $this->tenantId())->orderBy('name')->get(),
            'routeOptions' => $this->routeOptions(),
        ]);
    }

    public function updateWaybill(Request $request, Waybill $waybill): RedirectResponse
    {
        $this->ensureWaybill($waybill);
        abort_unless($waybill->can_edit_at_front_desk, 422, 'Dispatched waybills cannot be edited by the front desk.');
        $data = $this->validatedWaybill($request);
        $waybill->update($data + ['payment_status' => $data['payment_method'] === 'credit_account' ? 'credit' : 'paid']);

        return redirect()->route('front-desk.waybills.show', $waybill)->with('success', 'Waybill updated.');
    }

    public function manifests(): View
    {
        return view('company.front-desk.manifests.index', [
            'manifests' => $this->manifestsBase()->with(['vehicle', 'driver'])->withCount('waybills')->latest()->paginate(12),
        ]);
    }

    public function createManifest(): View
    {
        return view('company.front-desk.manifests.create', [
            'routeOptions' => $this->routeOptions(),
            'vehicles' => $this->availableVehicles()->get(),
            'drivers' => $this->availableDrivers()->get(),
        ]);
    }

    public function storeManifest(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'origin_location' => ['required', 'string', 'max:255'],
            'destination_location' => ['required', 'string', 'max:255'],
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'expected_packages' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string'],
        ]);
        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);

        abort_unless($this->vehicleCanLoad($vehicle), 422, 'Selected truck is not ready for loading.');
        $this->ensureVehicleCanStartFrom($vehicle, $data['origin_location']);
        abort_unless($this->driverCanLoad($driver), 422, 'Selected driver is not ready for assignment.');

        $manifest = ParcelManifest::create($data + [
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'manifest_number' => $this->nextManifestNumber(),
            'status' => 'open',
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('front-desk.manifests.show', $manifest)->with('success', 'Vehicle load planned. Scan only the parcels that physically enter this truck.');
    }

    public function showManifest(ParcelManifest $manifest): View
    {
        $this->ensureManifest($manifest);
        $manifest->load(['vehicle', 'driver', 'waybills' => fn ($query) => $query->latest()]);

        return view('company.front-desk.manifests.show', [
            'manifest' => $manifest,
            'vehicles' => $this->availableVehicles($manifest)->get(),
            'drivers' => $this->availableDrivers($manifest)->get(),
        ]);
    }

    public function updateManifestAssignment(Request $request, ParcelManifest $manifest): RedirectResponse
    {
        $this->ensureManifest($manifest);
        abort_if(in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true), 422, 'Closed or dispatched manifests cannot be reassigned here.');

        $data = $request->validate([
            'vehicle_id' => ['required', Rule::exists('vehicles', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'driver_id' => ['required', Rule::exists('drivers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
        ]);

        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $driver = Driver::where('tenant_id', $this->tenantId())->findOrFail($data['driver_id']);

        abort_unless($this->vehicleCanLoad($vehicle, $manifest), 422, 'Selected truck is not ready or is reserved by another active manifest.');
        $this->ensureVehicleCanStartFrom($vehicle, $manifest->origin_location);
        abort_unless($this->driverCanLoad($driver, $manifest), 422, 'Selected driver is not ready or is reserved by another active manifest.');

        $manifest->update([
            'vehicle_id' => $vehicle->id,
            'driver_id' => $driver->id,
        ]);

        return back()->with('success', 'Truck and driver updated for this vehicle load.');
    }

    public function scanManifest(Request $request, ParcelManifest $manifest): RedirectResponse
    {
        $this->ensureManifest($manifest);
        abort_if(in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true), 422, 'Closed manifests cannot be modified.');
        $data = $request->validate(['tracking_number' => ['required', 'string']]);
        $waybill = $this->waybillsBase()
            ->where(function ($query) use ($data) {
                $query->where('tracking_number', $data['tracking_number'])->orWhere('barcode', $data['tracking_number']);
            })
            ->firstOrFail();

        abort_if(in_array($waybill->status, ['dispatched', 'in_transit', 'delivered', 'cancelled'], true), 422, 'This waybill is already beyond front desk loading.');
        abort_unless(
            $this->sameRouteDirection($manifest->origin_location, $waybill->origin_location)
            && $this->sameRouteDirection($manifest->destination_location, $waybill->destination_location),
            422,
            'Route mismatch. This manifest is '.$manifest->origin_location.' to '.$manifest->destination_location.', but the waybill is '.$waybill->origin_location.' to '.$waybill->destination_location.'.'
        );

        DB::transaction(function () use ($manifest, $waybill) {
            $manifest->waybills()->syncWithoutDetaching([
                $waybill->id => [
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'scanned_at' => now(),
                    'scanned_by' => auth()->id(),
                ],
            ]);
            $manifest->update(['status' => 'loading']);
            $fromStatus = $waybill->status;
            $waybill->update(['status' => 'manifested', 'manifested_at' => now()]);
            $this->recordStatus($waybill, $fromStatus, 'manifested', 'Package scanned onto manifest '.$manifest->manifest_number.'.');
        });

        return back()->with('success', 'Package added to this vehicle load.');
    }

    public function closeManifest(ParcelManifest $manifest): RedirectResponse
    {
        $this->ensureManifest($manifest);
        abort_if(in_array($manifest->status, ['closed', 'dispatched', 'cancelled'], true), 422, 'Manifest is already closed.');
        abort_unless($manifest->vehicle_id && $manifest->driver_id, 422, 'Assign a truck and driver before closing this manifest.');
        abort_unless($manifest->waybills()->count() > 0 || $manifest->shipmentOrders()->count() > 0, 422, 'Scan at least one consignment before closing this manifest.');
        $manifest->update(['status' => 'closed', 'closed_at' => now(), 'closed_by' => auth()->id()]);

        return back()->with('success', 'Vehicle load closed. Unscanned waybills remain waiting for the next load.');
    }

    public function search(Request $request): View
    {
        $results = collect();
        if ($request->filled('q')) {
            $results = $this->waybillsBase()
                ->where(function ($query) use ($request) {
                    $query->where('tracking_number', 'like', '%'.$request->q.'%')
                        ->orWhere('barcode', 'like', '%'.$request->q.'%')
                        ->orWhere('shipper_phone', 'like', '%'.$request->q.'%')
                        ->orWhere('consignee_phone', 'like', '%'.$request->q.'%')
                        ->orWhere('shipper_name', 'like', '%'.$request->q.'%')
                        ->orWhere('consignee_name', 'like', '%'.$request->q.'%');
                })
                ->latest()
                ->limit(20)
                ->get();
        }

        return view('company.front-desk.search', compact('results'));
    }

    public function reports(): View
    {
        return view('company.front-desk.reports', [
            'stats' => $this->todayStats(),
            'hourly' => $this->waybillsBase()
                ->whereDate('created_at', today())
                ->selectRaw('HOUR(created_at) as hour, count(*) as total, sum(amount) as amount')
                ->groupBy('hour')
                ->orderBy('hour')
                ->get(),
            'recentWaybills' => $this->waybillsBase()->whereDate('created_at', today())->latest()->limit(10)->get(),
            'clerks' => \App\Models\User::where('tenant_id', $this->tenantId())->where('role', 'front_desk_clerk')->where('id', '!=', auth()->id())->orderBy('name')->get(),
            'cashReconciliation' => CashDrawerReconciliation::where('tenant_id', $this->tenantId())->where('clerk_id', auth()->id())->whereDate('business_date', today())->first(),
        ]);
    }

    public function reconcileCash(Request $request): RedirectResponse
    {
        $stats = $this->todayStats();
        $data = $request->validate([
            'starting_cash' => ['required', 'numeric', 'min:0'],
            'actual_cash' => ['required', 'numeric', 'min:0'],
            'difference_reason' => ['nullable', 'string'],
            'handover_notes' => ['nullable', 'string'],
            'handover_to' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('role', 'front_desk_clerk'))],
        ]);
        $expected = (float) $data['starting_cash'] + (float) $stats['cash'];
        $difference = (float) $data['actual_cash'] - $expected;
        abort_if($difference != 0.0 && blank($data['difference_reason'] ?? null), 422, 'Please explain the cash drawer difference.');

        $reconciliation = CashDrawerReconciliation::firstOrNew([
            'tenant_id' => $this->tenantId(),
            'clerk_id' => auth()->id(),
            'business_date' => today()->toDateString(),
        ]);
        if (!$reconciliation->exists) {
            $reconciliation->id = (string) Str::uuid();
        }
        $reconciliation->fill($data + [
            'cash_collected' => $stats['cash'],
            'expected_cash' => $expected,
            'difference' => $difference,
            'completed_at' => now(),
        ])->save();

        return back()->with('success', 'Cash drawer reconciled and handover notes saved.');
    }

    private function validatedWaybill(Request $request): array
    {
        $data = $request->validate([
            'customer_id' => ['nullable', Rule::exists('customers', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'service_type' => ['required', Rule::in(['regular', 'express', 'same_day'])],
            'shipper_name' => ['required', 'string', 'max:255'],
            'shipper_phone' => ['required', 'string', 'max:50'],
            'shipper_email' => ['nullable', 'email', 'max:255'],
            'origin_location' => ['required', 'string'],
            'consignee_name' => ['required', 'string', 'max:255'],
            'consignee_phone' => ['required', 'string', 'max:50'],
            'destination_location' => ['required', 'string'],
            'package_name' => ['required', 'string', 'max:255'],
            'package_description' => ['nullable', 'string'],
            'weight_kg' => ['required', 'numeric', 'min:0.1'],
            'length_cm' => ['nullable', 'numeric', 'min:0'],
            'width_cm' => ['nullable', 'numeric', 'min:0'],
            'height_cm' => ['nullable', 'numeric', 'min:0'],
            'pieces' => ['required', 'integer', 'min:1'],
            'declared_value' => ['nullable', 'numeric', 'min:0'],
            'is_fragile' => ['nullable', 'boolean'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_method' => ['required', Rule::in(['cash', 'mobile_money', 'card', 'credit_account'])],
            'payment_reference' => ['nullable', 'string', 'max:120'],
            'notes' => ['nullable', 'string'],
        ]);
        $data['is_fragile'] = $request->boolean('is_fragile');

        return $data;
    }

    private function todayStats(): array
    {
        $today = $this->waybillsBase()->whereDate('created_at', today());

        return [
            'waybills' => (clone $today)->count(),
            'collections' => (float) (clone $today)->whereIn('payment_status', ['paid', 'credit'])->sum('amount'),
            'cash' => (float) (clone $today)->where('payment_method', 'cash')->sum('amount'),
            'mobile_money' => (float) (clone $today)->where('payment_method', 'mobile_money')->sum('amount'),
            'card' => (float) (clone $today)->where('payment_method', 'card')->sum('amount'),
            'credit' => (float) (clone $today)->where('payment_method', 'credit_account')->sum('amount'),
            'ready' => (clone $today)->where('status', 'received')->count(),
            'unclaimed' => $this->waybillsBase()->whereIn('status', ['unclaimed', 'reminded', 'escalated', 'return_initiated'])->count(),
        ];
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

    private function routeOptions(): array
    {
        return auth()->user()->tenant?->settings['routes'] ?? [];
    }

    private function printSettings(): array
    {
        $tenant = auth()->user()->tenant;

        return array_merge([
            'brand_name' => $tenant?->name ?? 'Transport Company',
            'phone' => $tenant?->phone,
            'email' => $tenant?->email,
            'address' => $tenant?->address,
            'tax_id' => $tenant?->tax_id,
            'accent_color' => '#7ed957',
            'thermal_width' => 80,
            'show_logo' => true,
            'logo_url' => $tenant?->logo_url,
            'grn_terms' => 'Goods are received subject to inspection. Keep this note for tracking, claims, and pickup verification.',
            'footer_note' => 'Powered by TruckFlow',
        ], $tenant?->settings['print'] ?? []);
    }

    private function availableVehicles(?ParcelManifest $manifest = null)
    {
        return Vehicle::where('tenant_id', $this->tenantId())
            ->where('status', 'available')
            ->where('maintenance_lockout', false)
            ->whereNull('retired_at')
            ->whereNotIn('id', ParcelManifest::where('tenant_id', $this->tenantId())
                ->whereIn('status', ['open', 'loading', 'closed'])
                ->whereNull('trip_id')
                ->when($manifest, fn ($query) => $query->where('id', '!=', $manifest->id))
                ->whereNotNull('vehicle_id')
                ->select('vehicle_id'))
            ->orderBy('registration_number');
    }

    private function availableDrivers(?ParcelManifest $manifest = null)
    {
        return Driver::where('tenant_id', $this->tenantId())
            ->where('status', 'active')
            ->where('availability_status', 'available')
            ->where('license_expiry', '>', now())
            ->whereNotIn('id', ParcelManifest::where('tenant_id', $this->tenantId())
                ->whereIn('status', ['open', 'loading', 'closed'])
                ->whereNull('trip_id')
                ->when($manifest, fn ($query) => $query->where('id', '!=', $manifest->id))
                ->whereNotNull('driver_id')
                ->select('driver_id'))
            ->orderBy('name');
    }

    private function vehicleCanLoad(Vehicle $vehicle, ?ParcelManifest $manifest = null): bool
    {
        return $vehicle->status === 'available'
            && ! $vehicle->maintenance_lockout
            && ! $vehicle->retired_at
            && ! ParcelManifest::where('tenant_id', $this->tenantId())
                ->whereIn('status', ['open', 'loading', 'closed'])
                ->whereNull('trip_id')
                ->when($manifest, fn ($query) => $query->where('id', '!=', $manifest->id))
                ->where('vehicle_id', $vehicle->id)
                ->exists();
    }

    private function ensureVehicleCanStartFrom(Vehicle $vehicle, ?string $origin): void
    {
        $origin = trim((string) $origin);
        abort_if($origin === '', 422, 'Manifest origin is required before selecting a truck.');

        if (blank($vehicle->current_location)) {
            $vehicle->forceFill([
                'current_location' => $origin,
                'home_base' => $vehicle->home_base ?: $origin,
                'available_from' => $vehicle->available_from ?: now(),
                'location_source' => 'first_assigned_manifest_route',
            ])->save();

            return;
        }

        abort_unless(
            Str::of((string) $vehicle->current_location)->lower()->squish()->toString() === Str::of($origin)->lower()->squish()->toString(),
            422,
            'Truck '.$vehicle->registration_number.' is in '.$vehicle->current_location.'. Choose a truck in '.$origin.' or create a reposition trip.'
        );
    }

    private function driverCanLoad(Driver $driver, ?ParcelManifest $manifest = null): bool
    {
        return $driver->status === 'active'
            && $driver->availability_status === 'available'
            && $driver->license_expiry
            && $driver->license_expiry->isFuture()
            && ! ParcelManifest::where('tenant_id', $this->tenantId())
                ->whereIn('status', ['open', 'loading', 'closed'])
                ->whereNull('trip_id')
                ->when($manifest, fn ($query) => $query->where('id', '!=', $manifest->id))
                ->where('driver_id', $driver->id)
                ->exists();
    }

    private function waybillsBase()
    {
        return Waybill::where('tenant_id', $this->tenantId());
    }

    private function manifestsBase()
    {
        return ParcelManifest::where('tenant_id', $this->tenantId());
    }

    private function nextTrackingNumber(string $origin, string $destination): string
    {
        $from = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $origin) ?: 'ORG', 0, 3));
        $to = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $destination) ?: 'DST', 0, 3));

        $sequence = Waybill::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1;

        return $from.'-'.$to.'-'.now()->format('ymd').'-'.TenantReference::code($this->tenantId()).'-'.str_pad((string) $sequence, 4, '0', STR_PAD_LEFT);
    }

    private function collectionOtp(): string
    {
        return str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
    }

    private function ensureCollectionOtp(Waybill $waybill): void
    {
        if ($waybill->collection_otp) {
            return;
        }

        $waybill->update([
            'collection_otp' => $this->collectionOtp(),
            'collection_otp_expires_at' => now()->addDays(14),
        ]);
        $waybill->refresh();
    }

    private function nextManifestNumber(): string
    {
        return TenantReference::make('MF', ParcelManifest::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1, $this->tenantId());
    }

    private function sendWaybillNotifications(Waybill $waybill): void
    {
        $trackingUrl = route('tracking.form', ['identifier' => $waybill->tracking_number]);

        $messages = [
            [
                'phone' => $waybill->shipper_phone,
                'message' => "Your package {$waybill->tracking_number} has been received. Track it here: {$trackingUrl}",
            ],
            [
                'phone' => $waybill->consignee_phone,
                'message' => "{$waybill->shipper_name} has sent you a package. Tracking: {$waybill->tracking_number}. Track it here: {$trackingUrl}",
            ],
        ];

        foreach ($messages as $message) {
            $this->sendSms($message['phone'], $message['message'], ['purpose' => 'waybill_tracking', 'waybill_id' => $waybill->id]);
        }
    }

    private function sendSms(?string $phone, string $message, array $context = []): bool
    {
        return app(SmsService::class)->send((string) $phone, $message, $context);
    }

    private function recordStatus(Waybill $waybill, ?string $fromStatus, string $toStatus, ?string $notes = null): void
    {
        WaybillStatusHistory::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'waybill_id' => $waybill->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'notes' => $notes,
            'changed_by' => auth()->id(),
        ]);
    }

    private function ensureWaybill(Waybill $waybill): void
    {
        abort_unless($waybill->tenant_id === $this->tenantId(), 404);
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
}
