<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use App\Models\MaintenanceDefect;
use App\Models\MaintenanceInspection;
use App\Models\MaintenanceLabourLog;
use App\Models\MaintenanceLog;
use App\Models\SparePart;
use App\Models\SparePartMovement;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\WorkshopRequest;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use App\Support\TenantReference;

class MaintenanceController extends Controller
{
    public function index(Request $request): View
    {
        $tenantId = $this->tenantId();
        $logs = MaintenanceLog::with(['vehicle', 'mechanic'])
            ->withCount(['workshopRequests', 'partMovements', 'assetEvents', 'expenses', 'inspections', 'defects', 'labourLogs'])
            ->where('tenant_id', $tenantId)
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest('scheduled_at')->paginate(15)->withQueryString();

        $dueVehicles = Vehicle::where('tenant_id', $tenantId)
            ->whereNotNull('next_service_odometer')
            ->whereColumn('current_odometer_km', '>=', 'next_service_odometer')
            ->orderByRaw('(current_odometer_km - next_service_odometer) desc')->get();

        $dueSoon = Vehicle::where('tenant_id', $tenantId)
            ->whereNotNull('next_service_odometer')
            ->whereColumn('current_odometer_km', '<', 'next_service_odometer')
            ->whereRaw('next_service_odometer - current_odometer_km <= 500')
            ->get();

        return view('company.owner.maintenance.index', compact('logs', 'dueVehicles', 'dueSoon'));
    }

    public function create(Request $request): View
    {
        $tenantId = $this->tenantId();
        $vehicles = Vehicle::where('tenant_id', $tenantId)->where('status', '!=', 'retired')->orderBy('registration_number')->get();
        $mechanics = User::where('tenant_id', $tenantId)->where('role', 'mechanic')->where('is_active', true)->orderBy('name')->get();
        $selectedVehicle = $request->vehicle;
        $serviceTypes = $this->serviceTypes();
        $checklistTemplates = $this->maintenanceChecklists();
        $workshopUsesOperationLocation = $this->workshopUsesOperationLocation();
        $operationLocations = $this->operationLocations();
        $defaultOperationLocation = $this->defaultOperationLocation();

        return view('company.owner.maintenance.create', compact(
            'vehicles',
            'mechanics',
            'selectedVehicle',
            'serviceTypes',
            'checklistTemplates',
            'workshopUsesOperationLocation',
            'operationLocations',
            'defaultOperationLocation'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedSchedule($request);
        $data['service_type'] = $this->resolveServiceType($request, $data['service_type']);
        $data['checklist_template_key'] = $this->resolveChecklistTemplateKey($data['checklist_template_key'] ?? null);
        $data['operation_location'] = $this->validatedOperationLocation($request);
        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->findOrFail($data['vehicle_id']);
        $log = MaintenanceLog::create($data + [
            'id' => (string) Str::uuid(),
            'job_card_number' => $this->nextJobCardNumber(),
            'tenant_id' => $this->tenantId(),
            'created_by' => auth()->id(),
        ]);

        if ($data['priority'] === 'critical' || ($vehicle->service_remaining_km !== null && $vehicle->service_remaining_km <= -500)) {
            $vehicle->update([
                'maintenance_lockout' => true,
                'maintenance_lockout_reason' => 'Maintenance overdue or critical service scheduled.',
                'status' => 'maintenance',
            ]);
        }

        return redirect()->route('owner.maintenance.show', $log)->with('success', 'Maintenance work order scheduled.');
    }

    public function show(MaintenanceLog $maintenance): View
    {
        $this->ensureTenant($maintenance);
        $maintenance->load([
            'vehicle.assets',
            'vehicle.currentDriver.driver',
            'vehicle.currentDriver.vehicle',
            'mechanic',
            'latestInspection.inspector',
        ]);
        $maintenance->loadCount(['workshopRequests', 'partMovements', 'assetEvents', 'expenses', 'defects', 'labourLogs']);

        $relatedWorkshopRequests = WorkshopRequest::with(['items.part'])
            ->where('tenant_id', $this->tenantId())
            ->where('source_type', 'maintenance_schedule')
            ->where('source_id', $maintenance->id)
            ->latest()
            ->limit(8)
            ->get();

        $relatedPartMovements = SparePartMovement::with('part')
            ->where('tenant_id', $this->tenantId())
            ->where('maintenance_log_id', $maintenance->id)
            ->latest()
            ->limit(8)
            ->get();

        $relatedExpenses = Expense::with(['tenant', 'createdBy', 'approvedBy'])
            ->where('tenant_id', $this->tenantId())
            ->where('maintenance_log_id', $maintenance->id)
            ->latest()
            ->limit(8)
            ->get();

        $defects = MaintenanceDefect::where('tenant_id', $this->tenantId())
            ->where('maintenance_log_id', $maintenance->id)
            ->latest()
            ->limit(10)
            ->get();

        $labourLogs = MaintenanceLabourLog::with('mechanic')
            ->where('tenant_id', $this->tenantId())
            ->where('maintenance_log_id', $maintenance->id)
            ->latest('started_at')
            ->limit(10)
            ->get();

        $relatedTotals = [
            'workshop_cost' => WorkshopRequest::where('tenant_id', $this->tenantId())
                ->where('source_type', 'maintenance_schedule')
                ->where('source_id', $maintenance->id)
                ->sum('total_cost'),
            'parts_cost' => SparePartMovement::where('tenant_id', $this->tenantId())
                ->where('maintenance_log_id', $maintenance->id)
                ->sum('total_cost'),
            'expenses' => Expense::query()
                ->where('tenant_id', $this->tenantId())
                ->where('maintenance_log_id', $maintenance->id)
                ->sum('amount'),
            'labour' => MaintenanceLabourLog::where('tenant_id', $this->tenantId())
                ->where('maintenance_log_id', $maintenance->id)
                ->sum('total_cost'),
        ];

        $inspectionItems = $this->inspectionItems($maintenance);
        $mechanics = User::where('tenant_id', $this->tenantId())
            ->where('role', 'mechanic')
            ->where('is_active', true)
            ->orderBy('name')
            ->get();
        $allParts = SparePart::where('tenant_id', $this->tenantId())
            ->where('is_active', true)
            ->orderBy('name')
            ->limit(120)
            ->get();
        $openWorkshopRequests = WorkshopRequest::with('items.part')
            ->where('tenant_id', $this->tenantId())
            ->where('vehicle_id', $maintenance->vehicle_id)
            ->whereIn('status', ['approved', 'purchased'])
            ->latest()
            ->limit(40)
            ->get();
        $expensePolicy = $this->expensePolicy();
        $workshopUsesOperationLocation = $this->workshopUsesOperationLocation();
        $operationLocations = $this->operationLocations();

        return view('company.owner.maintenance.show', compact(
            'maintenance',
            'relatedWorkshopRequests',
            'relatedPartMovements',
            'relatedExpenses',
            'relatedTotals',
            'defects',
            'labourLogs',
            'inspectionItems',
            'mechanics',
            'allParts',
            'openWorkshopRequests',
            'expensePolicy',
            'workshopUsesOperationLocation',
            'operationLocations'
        ));
    }

    public function print(Request $request, MaintenanceLog $maintenance): View
    {
        $this->ensureTenant($maintenance);
        $mode = $request->query('mode') === 'blank' ? 'blank' : 'completed';
        $maintenance->load([
            'vehicle.currentDriver.driver',
            'vehicle.currentDriver.vehicle',
            'mechanic',
            'latestInspection.inspector',
            'defects',
            'labourLogs.mechanic',
            'workshopRequests.items.part',
            'partMovements.part',
            'expenses' => fn ($query) => $query->with(['tenant', 'createdBy', 'approvedBy'])->latest(),
        ]);

        return view('company.owner.maintenance.print', [
            'maintenance' => $maintenance,
            'inspectionItems' => $this->inspectionItems($maintenance),
            'tenant' => auth()->user()->tenant,
            'mode' => $mode,
            'workshopUsesOperationLocation' => $this->workshopUsesOperationLocation(),
        ]);
    }

    public function start(MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        $maintenance->update(['status' => 'in_progress', 'started_at' => now()]);
        $maintenance->vehicle->update(['status' => 'maintenance']);

        return back()->with('success', 'Maintenance work is now in progress.');
    }

    public function updateJobCardNames(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);

        $data = $request->validate([
            'driver_name' => ['nullable', 'string', 'max:255'],
            'mechanic_name' => ['nullable', 'string', 'max:255'],
            'foreman_name' => ['nullable', 'string', 'max:255'],
            'manager_name' => ['nullable', 'string', 'max:255'],
        ]);

        $maintenance->update($data);

        return back()->with('success', 'Job card names saved.');
    }

    public function complete(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_if($maintenance->status === 'completed', 422, 'This work order is already completed.');
        $data = $request->validate([
            'odometer_at_service' => ['required', 'numeric', 'min:0'],
            'labor_cost' => ['required', 'numeric', 'min:0'],
            'parts_cost' => ['required', 'numeric', 'min:0'],
            'work_performed' => ['required', 'string'],
            'parts_replaced' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($maintenance, $data) {
            $total = (float) $data['labor_cost'] + (float) $data['parts_cost'];
            $maintenance->update([
                'status' => 'completed',
                'completed_at' => now(),
                'odometer_at_service' => $data['odometer_at_service'],
                'labor_cost' => $data['labor_cost'],
                'parts_cost' => $data['parts_cost'],
                'total_cost' => $total,
                'work_performed' => $data['work_performed'],
                'parts_replaced' => array_values(array_filter(array_map('trim', explode(',', $data['parts_replaced'] ?? '')))),
                'notes' => $data['notes'] ?? null,
            ]);

            $vehicle = $maintenance->vehicle;
            $odometer = max((float) $vehicle->current_odometer_km, (float) $data['odometer_at_service']);
            $vehicle->update([
                'current_odometer_km' => $odometer,
                'last_service_odometer' => $data['odometer_at_service'],
                'next_service_odometer' => (float) $data['odometer_at_service'] + (int) $vehicle->service_interval_km,
                'last_maintenance_at' => now(),
                'next_maintenance_at' => null,
                'maintenance_lockout' => false,
                'maintenance_lockout_reason' => null,
                'status' => 'available',
            ]);

            if ($total > 0) {
                Expense::create([
                    'id' => (string) Str::uuid(),
                    'tenant_id' => $this->tenantId(),
                    'trip_id' => null,
                    'driver_id' => null,
                    'vehicle_id' => $maintenance->vehicle_id,
                    'maintenance_log_id' => $maintenance->id,
                    'workshop_request_id' => null,
                    'category' => 'repair',
                    'amount' => $total,
                    'currency' => auth()->user()->tenant?->settings['currency'] ?? 'TZS',
                    'description' => trim('Maintenance completed: '.ucwords(str_replace('_', ' ', $maintenance->service_type))."\n".$data['work_performed']),
                    'receipt_number' => 'MAINT-'.$maintenance->id,
                    'expense_date' => now()->toDateString(),
                    'status' => 'approved',
                    'source_role' => auth()->user()?->role ?? 'company_admin',
                    'created_by' => auth()->id(),
                    'approved_by' => auth()->id(),
                    'approved_at' => now(),
                ]);
            }
        });

        return back()->with('success', 'Maintenance completed and the vehicle service schedule was reset.');
    }

    public function storeInspection(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_if(in_array($maintenance->status, ['completed', 'cancelled'], true), 422, 'This work order is already closed.');

        $allowedChecklist = array_keys($this->inspectionItems($maintenance));
        $data = $request->validate([
            'odometer_km' => ['nullable', 'numeric', 'min:0'],
            'checklist' => ['required', 'array'],
            'checklist.*' => ['required', Rule::in(['ok', 'repair', 'critical', 'na'])],
            'remarks' => ['nullable', 'string', 'max:2000'],
        ]);

        $checklist = collect($data['checklist'])
            ->only($allowedChecklist)
            ->map(fn ($value) => (string) $value)
            ->all();

        MaintenanceInspection::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'maintenance_log_id' => $maintenance->id,
            'inspector_id' => auth()->id(),
            'odometer_km' => $data['odometer_km'] ?? null,
            'checklist' => $checklist,
            'remarks' => $data['remarks'] ?? null,
            'submitted_at' => now(),
        ]);

        return back()->with('success', 'Inspection checklist saved.');
    }

    public function storeDefect(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_if(in_array($maintenance->status, ['completed', 'cancelled'], true), 422, 'This work order is already closed.');

        $data = $request->validate([
            'category' => ['required', 'string', 'max:80'],
            'component' => ['required', 'string', 'max:120'],
            'problem' => ['required', 'string', 'max:2000'],
            'severity' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'action_required' => ['required', Rule::in(['repair', 'replace', 'monitor'])],
            'photo' => ['nullable', 'image', 'max:3072'],
        ]);

        $photoPath = $request->hasFile('photo')
            ? $request->file('photo')->store('maintenance-defects', 'public')
            : null;

        MaintenanceDefect::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'maintenance_log_id' => $maintenance->id,
            'category' => $data['category'],
            'component' => $data['component'],
            'problem' => $data['problem'],
            'severity' => $data['severity'],
            'action_required' => $data['action_required'],
            'photo_path' => $photoPath,
            'created_by' => auth()->id(),
        ]);

        return back()->with('success', 'Defect added to the job card.');
    }

    public function resolveDefect(MaintenanceLog $maintenance, MaintenanceDefect $defect): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_unless($defect->tenant_id === $this->tenantId() && $defect->maintenance_log_id === $maintenance->id, 404);

        $defect->update(['status' => 'resolved']);

        return back()->with('success', 'Defect marked as resolved.');
    }

    public function storeLabour(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_if(in_array($maintenance->status, ['completed', 'cancelled'], true), 422, 'This work order is already closed.');

        $data = $request->validate([
            'mechanic_id' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('role', 'mechanic'))],
            'started_at' => ['required', 'date'],
            'ended_at' => ['nullable', 'date', 'after_or_equal:started_at'],
            'hours' => ['nullable', 'numeric', 'min:0'],
            'labour_rate' => ['nullable', 'numeric', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $hours = (float) ($data['hours'] ?? 0);
        if ($hours <= 0 && ! empty($data['ended_at'])) {
            $hours = max(0, Carbon::parse($data['started_at'])->diffInMinutes(Carbon::parse($data['ended_at'])) / 60);
        }

        $rate = (float) ($data['labour_rate'] ?? 0);
        $total = $hours * $rate;

        DB::transaction(function () use ($maintenance, $data, $hours, $rate, $total) {
            MaintenanceLabourLog::create([
                'id' => (string) Str::uuid(),
                'tenant_id' => $this->tenantId(),
                'maintenance_log_id' => $maintenance->id,
                'mechanic_id' => $data['mechanic_id'] ?? $maintenance->mechanic_id,
                'started_at' => $data['started_at'],
                'ended_at' => $data['ended_at'] ?? null,
                'hours' => $hours,
                'labour_rate' => $rate,
                'total_cost' => $total,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
            ]);

            $labourCost = MaintenanceLabourLog::where('tenant_id', $this->tenantId())
                ->where('maintenance_log_id', $maintenance->id)
                ->sum('total_cost');

            $maintenance->update([
                'labor_cost' => $labourCost,
                'total_cost' => $labourCost + (float) $maintenance->parts_cost,
            ]);
        });

        return back()->with('success', 'Labour added to the job card.');
    }

    public function approve(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);

        $data = $request->validate([
            'stage' => ['required', Rule::in(['driver', 'mechanic', 'foreman', 'manager'])],
        ]);

        $approvals = $maintenance->approvals ?? [];
        $approvals[$data['stage']] = [
            'user_id' => auth()->id(),
            'name' => auth()->user()?->name,
            'approved_at' => now()->toDateTimeString(),
        ];

        $maintenance->update(['approvals' => $approvals]);

        return back()->with('success', ucfirst($data['stage']).' approval recorded.');
    }

    public function cancel(Request $request, MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);
        abort_unless($maintenance->canBeCancelled(), 422, 'This work order can no longer be cancelled.');

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        DB::transaction(function () use ($maintenance, $data) {
            $notes = trim((string) $maintenance->notes);
            $reason = trim((string) ($data['reason'] ?? ''));

            if ($reason !== '') {
                $notes = trim($notes."\n\nCancelled: ".$reason);
            }

            $maintenance->update([
                'status' => 'cancelled',
                'notes' => $notes ?: $maintenance->notes,
            ]);

            $this->releaseVehicleIfNoOpenMaintenance($maintenance->vehicle);
        });

        return redirect()->route('owner.maintenance.show', $maintenance)->with('success', 'Maintenance work order cancelled.');
    }

    public function destroy(MaintenanceLog $maintenance): RedirectResponse
    {
        $this->ensureTenant($maintenance);

        abort_unless(
            $maintenance->canBeDeleted(),
            422,
            'This work order already has related workshop, parts, asset, or expense history. Cancel it instead of deleting it.'
        );

        DB::transaction(function () use ($maintenance) {
            $vehicle = $maintenance->vehicle;
            $maintenance->delete();
            $this->releaseVehicleIfNoOpenMaintenance($vehicle);
        });

        return redirect()->route('owner.maintenance.index')->with('success', 'Scheduled maintenance deleted.');
    }

    private function validatedSchedule(Request $request): array
    {
        return $request->validate([
            'vehicle_id' => ['required', 'uuid'],
            'mechanic_id' => ['nullable', 'uuid', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId())->where('role', 'mechanic'))],
            'service_type' => ['required', 'string', 'max:80'],
            'new_service_type' => ['nullable', 'required_if:service_type,__new', 'string', 'max:80'],
            'checklist_template_key' => ['nullable', 'string', 'max:120'],
            'priority' => ['required', Rule::in(['low', 'medium', 'high', 'critical'])],
            'scheduled_at' => ['required', 'date'],
            'expected_finish_at' => ['nullable', 'date', 'after_or_equal:scheduled_at'],
            'estimated_cost' => ['nullable', 'numeric', 'min:0'],
            'work_requested' => ['required', 'string'],
            'notes' => ['nullable', 'string'],
            'operation_location' => ['nullable', 'string', 'max:120'],
        ]);
    }

    private function resolveServiceType(Request $request, string $serviceType): string
    {
        if ($serviceType !== '__new') {
            if (! array_key_exists($serviceType, $this->serviceTypes())) {
                abort(422, 'Select a valid service type or add a new one.');
            }

            return $serviceType;
        }

        $label = trim((string) $request->input('new_service_type'));
        $key = Str::of($label)->lower()->squish()->slug('_')->limit(80, '')->toString();

        abort_if(blank($key), 422, 'Enter a valid service type name.');

        $tenant = auth()->user()->tenant;
        $settings = $tenant->settings ?? [];
        $customTypes = collect($settings['maintenance_service_types'] ?? [])
            ->filter(fn ($item) => filled($item['key'] ?? null) && filled($item['label'] ?? null))
            ->keyBy('key');

        $customTypes[$key] = ['key' => $key, 'label' => Str::of($label)->squish()->title()->toString()];
        $settings['maintenance_service_types'] = $customTypes->values()->all();
        $tenant->settings = $settings;
        $tenant->save();

        return $key;
    }

    private function serviceTypes(): array
    {
        $defaults = [
            'service_a' => 'Service A',
            'service_b' => 'Service B',
            'tire_rotation' => 'Tire rotation',
            'brake_inspection' => 'Brake inspection',
            'inspection' => 'Inspection',
            'repair' => 'Repair',
            'emergency_repair' => 'Emergency repair',
        ];

        $custom = collect(auth()->user()->tenant?->settings['maintenance_service_types'] ?? [])
            ->filter(fn ($item) => filled($item['key'] ?? null) && filled($item['label'] ?? null))
            ->mapWithKeys(fn ($item) => [$item['key'] => $item['label']])
            ->all();

        return $defaults + $custom;
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function workshopUsesOperationLocation(): bool
    {
        $tenant = auth()->user()->tenant;
        $settings = $tenant?->settings['operating_station_settings'] ?? [];

        return (bool) ($settings['use_for_workshop'] ?? false) && $this->operationLocations()->isNotEmpty();
    }

    private function operationLocations()
    {
        return collect(auth()->user()->tenant?->settings['operating_stations'] ?? [])
            ->filter(fn ($station) => ($station['is_active'] ?? true) && filled($station['name'] ?? null))
            ->pluck('name')
            ->values();
    }

    private function defaultOperationLocation(): ?string
    {
        $profileLocation = auth()->user()->teamProfile?->work_location;

        if (filled($profileLocation) && $this->operationLocations()->contains($profileLocation)) {
            return $profileLocation;
        }

        return $this->operationLocations()->first();
    }

    private function validatedOperationLocation(Request $request): ?string
    {
        if (! $this->workshopUsesOperationLocation()) {
            return null;
        }

        if (! $request->has('operation_location')) {
            return null;
        }

        $location = trim((string) $request->input('operation_location'));

        if ($location === '') {
            return $this->defaultOperationLocation();
        }

        abort_unless($this->operationLocations()->contains($location), 422, 'Select a valid operation location.');

        return $location;
    }

    private function nextJobCardNumber(): string
    {
        return TenantReference::make(
            'JC',
            MaintenanceLog::where('tenant_id', $this->tenantId())->whereDate('created_at', today())->count() + 1,
            $this->tenantId()
        );
    }

    private function inspectionItems(?MaintenanceLog $maintenance = null): array
    {
        $template = collect($this->maintenanceChecklists())
            ->firstWhere('key', $maintenance?->checklist_template_key)
            ?: collect($this->maintenanceChecklists())->first();

        return collect($template['items'] ?? [])
            ->mapWithKeys(fn ($label) => [Str::slug((string) $label, '_') => (string) $label])
            ->all();
    }

    private function resolveChecklistTemplateKey(?string $templateKey): ?string
    {
        $templates = collect($this->maintenanceChecklists());

        return $templates->contains('key', $templateKey)
            ? $templateKey
            : ($templates->first()['key'] ?? null);
    }

    private function maintenanceChecklists(): array
    {
        return auth()->user()->tenant?->settings['maintenance_checklists'] ?? $this->defaultMaintenanceChecklists();
    }

    private function defaultMaintenanceChecklists(): array
    {
        return [
            [
                'key' => 'truck_tractor_inspection',
                'name' => 'Truck Tractor Inspection',
                'description' => 'Default heavy vehicle service checklist.',
                'items' => ['Engine', 'Brakes', 'Suspension', 'Electrical', 'Tyres', 'Air system', 'Steering', 'Body', 'Lights', 'Fluids'],
            ],
            [
                'key' => 'minor_service',
                'name' => 'Minor Service Checklist',
                'description' => 'Quick service and safety review.',
                'items' => ['Oil level', 'Coolant', 'Brake fluid', 'Lights', 'Tyres', 'Battery', 'Wipers', 'Safety equipment'],
            ],
        ];
    }

    private function expensePolicy(): array
    {
        $tenant = auth()->user()->tenant;
        $policy = $tenant?->settings['expense_policy'] ?? [];
        $customCategories = collect($tenant?->settings['expense_categories'] ?? [])
            ->mapWithKeys(fn ($category) => [$category['key'] => array_merge($category, ['custom' => true])])
            ->all();

        return collect(Expense::defaultExpensePolicy() + $customCategories)
            ->map(fn (array $defaults, string $category) => array_merge($defaults, $policy[$category] ?? []))
            ->all();
    }

    private function ensureTenant(MaintenanceLog $maintenance): void
    {
        abort_unless($maintenance->tenant_id === $this->tenantId(), 404);
    }

    private function releaseVehicleIfNoOpenMaintenance(Vehicle $vehicle): void
    {
        $hasOpenMaintenance = MaintenanceLog::where('tenant_id', $this->tenantId())
            ->where('vehicle_id', $vehicle->id)
            ->whereIn('status', ['scheduled', 'in_progress'])
            ->exists();

        if (! $hasOpenMaintenance && $vehicle->status === 'maintenance') {
            $vehicle->update([
                'maintenance_lockout' => false,
                'maintenance_lockout_reason' => null,
                'status' => 'available',
            ]);
        }
    }
}
