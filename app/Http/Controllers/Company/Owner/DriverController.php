<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Driver;
use App\Models\DriverDocument;
use App\Models\DriverStatusEvent;
use App\Models\DriverVehicleAssignment;
use App\Models\User;
use App\Models\Vehicle;
use App\Services\UserInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DriverController extends Controller
{
    public function index(Request $request): View
    {
        $drivers = Driver::with('currentVehicle.vehicle')
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('employee_number', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->latest()->paginate(12)->withQueryString();

        return view('company.owner.drivers.index', compact('drivers'));
    }

    public function create(): View
    {
        return view('company.owner.drivers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $data = $this->storeFiles($request, $data);
        $sendInvite = false;
        $driver = DB::transaction(function () use ($data, &$sendInvite) {
            $driver = Driver::create($data + ['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'created_by' => auth()->id()]);
            $sendInvite = $this->syncDriverUser($driver, $data, true);
            DriverStatusEvent::create([
                'id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id, 'to_status' => $driver->status,
                'reason' => 'Driver profile created', 'changed_by' => auth()->id(),
            ]);

            return $driver;
        });

        $mailSent = $sendInvite ? $this->sendDriverInvitation($driver) : null;
        $message = match ($mailSent) {
            true => 'Driver profile created. Invitation email sent.',
            false => 'Driver profile created. Invitation email could not be sent; check mail settings.',
            default => 'Driver profile created. Add an email address later to invite the driver app user.',
        };

        return redirect()->route('owner.drivers.show', $driver)->with('success', $message);
    }

    public function show(Driver $driver): View
    {
        $this->ensureTenant($driver);
        $driver->load([
            'currentVehicle.vehicle',
            'documents',
            'user',
            'vehicleAssignments' => fn ($query) => $query->with('vehicle')->latest('assigned_at')->limit(10),
            'statusEvents' => fn ($query) => $query->with('changedBy')->latest()->limit(10),
            'trips' => fn ($query) => $query->latest()->limit(10),
        ]);
        $vehicles = Vehicle::where('tenant_id', $this->tenantId())
            ->whereIn('status', ['available', 'in_use'])
            ->where('maintenance_lockout', false)
            ->orderBy('registration_number')->get();
        $performance = $this->performance($driver);

        return view('company.owner.drivers.show', compact('driver', 'vehicles', 'performance'));
    }

    public function edit(Driver $driver): View
    {
        $this->ensureTenant($driver);

        return view('company.owner.drivers.edit', compact('driver'));
    }

    public function update(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $data = $this->storeFiles($request, $this->validated($request, $driver), $driver);
        $sendInvite = false;

        DB::transaction(function () use ($driver, $data, &$sendInvite) {
            $driver->update($data);
            $sendInvite = $this->syncDriverUser($driver->refresh(), $data);
        });

        if ($sendInvite) {
            $this->sendDriverInvitation($driver->refresh());
        }

        return redirect()->route('owner.drivers.show', $driver)->with('success', 'Driver profile updated.');
    }

    public function destroy(Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $driver->delete();

        return redirect()->route('owner.drivers.index')->with('success', 'Driver removed from the active roster.');
    }

    public function assignVehicle(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        abort_unless($driver->is_ready_for_assignment, 422, 'Driver is not eligible for vehicle assignment.');
        $data = $request->validate(['vehicle_id' => ['required', 'uuid']]);
        $vehicle = Vehicle::where('tenant_id', $this->tenantId())->where('maintenance_lockout', false)->findOrFail($data['vehicle_id']);
        abort_if(in_array($vehicle->status, ['maintenance', 'retired'], true), 422, 'Vehicle is not available for assignment.');

        DB::transaction(function () use ($driver, $vehicle) {
            DriverVehicleAssignment::where('tenant_id', $this->tenantId())
                ->whereNull('unassigned_at')
                ->where(fn ($query) => $query->where('driver_id', $driver->id)->orWhere('vehicle_id', $vehicle->id))
                ->update(['unassigned_at' => now(), 'unassigned_by' => auth()->id(), 'unassigned_reason' => 'Reassigned']);

            DriverVehicleAssignment::create([
                'id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id, 'vehicle_id' => $vehicle->id,
                'assigned_at' => now(), 'assigned_by' => auth()->id(),
            ]);
            $driver->update(['availability_status' => 'assigned']);
        });

        return back()->with('success', 'Vehicle assigned to driver.');
    }

    public function unassignVehicle(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $data = $request->validate(['reason' => ['nullable', 'string']]);
        $assignment = $driver->currentVehicle()->first();
        abort_unless($assignment, 422, 'Driver has no active vehicle assignment.');
        $assignment->update(['unassigned_at' => now(), 'unassigned_by' => auth()->id(), 'unassigned_reason' => $data['reason'] ?? 'Unassigned by owner']);
        $driver->update(['availability_status' => 'available']);

        return back()->with('success', 'Driver is no longer assigned to the vehicle.');
    }

    public function changeStatus(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $data = $request->validate([
            'status' => ['required', Rule::in(['active', 'suspended', 'on_leave', 'terminated'])],
            'suspended_until' => ['nullable', 'date'],
            'reason' => ['required_unless:status,active', 'nullable', 'string'],
            'disable_pwa' => ['nullable', 'boolean'],
        ]);
        $from = $driver->status;

        DB::transaction(function () use ($driver, $data, $from) {
            $driver->update([
                'status' => $data['status'],
                'availability_status' => $data['status'] === 'active' ? 'available' : 'unavailable',
                'suspended_until' => $data['status'] === 'suspended' ? ($data['suspended_until'] ?? null) : null,
                'status_reason' => $data['reason'] ?? null,
                'terminated_at' => $data['status'] === 'terminated' ? now()->toDateString() : null,
                'pwa_status' => !empty($data['disable_pwa']) ? 'disabled' : $driver->pwa_status,
            ]);
            DriverStatusEvent::create([
                'id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
                'driver_id' => $driver->id, 'from_status' => $from,
                'to_status' => $data['status'], 'effective_until' => $data['suspended_until'] ?? null,
                'reason' => $data['reason'] ?? null, 'changed_by' => auth()->id(),
            ]);
            if ($data['status'] !== 'active') {
                $driver->currentVehicle()->update([
                    'unassigned_at' => now(), 'unassigned_by' => auth()->id(),
                    'unassigned_reason' => 'Driver status changed to '.$data['status'],
                ]);
            }
        });

        return back()->with('success', 'Driver status updated and recorded in lifecycle history.');
    }

    public function updatePwa(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $data = $request->validate(['pwa_status' => ['required', Rule::in(['not_invited', 'invited', 'active', 'disabled'])]]);
        $driver->update($data);

        return back()->with('success', 'Driver app access state updated.');
    }

    public function resendInvitation(Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        abort_unless($driver->email, 422, 'Add an email address before inviting this driver.');

        DB::transaction(function () use ($driver) {
            $this->syncDriverUser($driver, [
                'name' => $driver->name,
                'email' => $driver->email,
                'phone' => $driver->phone,
            ], true);
        });

        return back()->with('success', $this->sendDriverInvitation($driver->refresh()) ? 'Driver invitation email sent.' : 'Driver invitation email could not be sent. Check mail settings.');
    }

    public function uploadDocument(Request $request, Driver $driver): RedirectResponse
    {
        $this->ensureTenant($driver);
        $data = $request->validate([
            'type' => ['required', Rule::in(['license', 'medical_cert', 'training_cert', 'police_clearance'])],
            'document' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
            'expiry_date' => ['nullable', 'date'],
        ]);
        DriverDocument::create([
            'id' => (string) Str::uuid(), 'driver_id' => $driver->id, 'type' => $data['type'],
            'file_url' => $request->file('document')->store('drivers/documents', 'public'),
            'expiry_date' => $data['expiry_date'] ?? null,
        ]);

        return back()->with('success', 'Optional driver document uploaded.');
    }

    private function validated(Request $request, ?Driver $driver = null): array
    {
        $tenantId = $this->tenantId();
        $licenseExpiryRules = ['required', 'date'];
        if (!$driver) {
            $licenseExpiryRules[] = 'after_or_equal:today';
        }

        return $request->validate([
            'employee_number' => ['required', 'string', 'max:50', Rule::unique('drivers')->where('tenant_id', $tenantId)->ignore($driver?->id)],
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:50', Rule::unique('drivers')->where('tenant_id', $tenantId)->ignore($driver?->id)],
            'email' => [
                'nullable',
                'email',
                'max:255',
                Rule::unique('drivers')->where('tenant_id', $tenantId)->ignore($driver?->id),
                Rule::unique('users')->where('tenant_id', $tenantId)->ignore($driver?->user_id),
            ],
            'date_of_birth' => ['nullable', 'date'],
            'national_id' => ['nullable', 'string', 'max:100'],
            'home_address' => ['nullable', 'string'],
            'license_number' => ['required', 'string', 'max:100'],
            'license_class' => ['nullable', 'string', 'max:20'],
            'license_expiry' => $licenseExpiryRules,
            'license_issuing_country' => ['nullable', 'string', 'max:100'],
            'hire_date' => ['nullable', 'date'],
            'employment_type' => ['required', Rule::in(['full_time', 'contract', 'casual'])],
            'daily_rate' => ['nullable', 'numeric', 'min:0'],
            'monthly_salary' => ['nullable', 'numeric', 'min:0'],
            'payment_method' => ['required', Rule::in(['bank_transfer', 'mobile_money', 'cash'])],
            'bank_name' => ['nullable', 'string', 'max:100'],
            'account_number' => ['nullable', 'string', 'max:100'],
            'emergency_contact_name' => ['nullable', 'string', 'max:255'],
            'emergency_contact_relationship' => ['nullable', 'string', 'max:100'],
            'emergency_contact_phone' => ['nullable', 'string', 'max:50'],
            'rating' => ['required', 'numeric', 'min:0', 'max:5'],
            'status' => ['required', Rule::in(['active', 'suspended', 'on_leave', 'terminated'])],
            'passport_photo' => ['nullable', 'image', 'max:3072'],
            'license_file' => ['nullable', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:5120'],
        ]);
    }

    private function storeFiles(Request $request, array $data, ?Driver $driver = null): array
    {
        unset($data['passport_photo'], $data['license_file']);
        foreach (['passport_photo' => 'passport_photo_url', 'license_file' => 'license_file_url'] as $input => $column) {
            if ($request->hasFile($input)) {
                if ($driver?->{$column}) {
                    Storage::disk('public')->delete($driver->{$column});
                }
                $data[$column] = $request->file($input)->store('drivers', 'public');
            }
        }

        return $data;
    }

    private function syncDriverUser(Driver $driver, array $data, bool $forceInvite = false): bool
    {
        if (blank($data['email'] ?? null)) {
            return false;
        }

        $user = $driver->user ?: User::firstOrNew([
            'tenant_id' => $this->tenantId(),
            'email' => $data['email'],
        ]);

        if (!$user->exists) {
            $user->id = (string) Str::uuid();
            $user->password_hash = Hash::make(Str::random(64));
            $user->role = 'driver';
            $user->is_active = false;
            $user->created_by = auth()->id();
        }

        $emailChanged = $user->exists && $user->email !== $data['email'];
        $user->fill([
            'tenant_id' => $this->tenantId(),
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? $driver->phone,
            'role' => 'driver',
        ]);

        if ($emailChanged) {
            $user->email_verified_at = null;
            $user->is_active = false;
        }

        $user->save();

        $driver->update([
            'user_id' => $user->id,
            'pwa_status' => $user->hasVerifiedEmail() && $user->is_active ? 'active' : 'invited',
        ]);

        return $forceInvite || !$user->hasVerifiedEmail() || !$user->is_active || $emailChanged;
    }

    private function sendDriverInvitation(Driver $driver): bool
    {
        $driver->loadMissing('user');
        if (!$driver->user) {
            return false;
        }

        try {
            app(UserInvitationService::class)->send($driver->user);
            return true;
        } catch (\Throwable $exception) {
            Log::warning('Driver invitation email could not be sent.', [
                'driver_id' => $driver->id,
                'user_id' => $driver->user_id,
                'error' => $exception->getMessage(),
            ]);
            return false;
        }
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureTenant(Driver $driver): void
    {
        abort_unless($driver->tenant_id === $this->tenantId(), 404);
    }

    private function performance(Driver $driver): array
    {
        $completed = $driver->trips()->whereIn('status', ['delivered', 'completed']);
        $tripCount = (clone $completed)->count();
        $onTime = (clone $completed)->whereNotNull('actual_arrival')->whereColumn('actual_arrival', '<=', 'planned_arrival')->count();
        $distance = (float) (clone $completed)->sum('actual_distance_km');
        $fuel = (float) (clone $completed)->sum('fuel_consumed_liters');

        return [
            'completed_trips' => $tripCount,
            'on_time_rate' => $tripCount ? round(($onTime / $tripCount) * 100, 1) : 0,
            'distance_km' => $distance,
            'fuel_efficiency' => $fuel > 0 ? round($distance / $fuel, 2) : 0,
            'fraud_flags' => $driver->expenses()->where('fraud_flag', true)->count(),
            'pending_expenses' => $driver->expenses()->where('status', 'pending')->count(),
        ];
    }
}
