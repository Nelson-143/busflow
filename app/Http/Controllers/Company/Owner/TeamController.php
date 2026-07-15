<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Role;
use App\Models\TeamMemberEvent;
use App\Models\TeamMemberProfile;
use App\Models\User;
use App\Models\Warehouse;
use App\Services\UserInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    private const ACTIVE_ROLES = ['dispatcher', 'front_desk_clerk', 'company_admin'];
    private const COMING_SOON_ROLES = ['warehouse_manager', 'mechanic', 'customs_agent', 'accountant'];
    private const ROLES = ['dispatcher', 'front_desk_clerk', 'company_admin', 'warehouse_manager', 'mechanic', 'customs_agent', 'accountant'];

    public function index(Request $request): View
    {
        $members = User::with('teamProfile.warehouse')
            ->where('tenant_id', $this->tenantId())
            ->whereIn('role', self::ROLES)
            ->whereHas('teamProfile')
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('role'), fn ($query) => $query->where('role', $request->role))
            ->latest()->paginate(15)->withQueryString();

        return view('company.owner.team.index', ['members' => $members, 'roles' => self::ROLES]);
    }

    public function create(): View
    {
        return view('company.owner.team.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        $user = DB::transaction(function () use ($data) {
            $user = User::create([
                'id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
                'name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null,
                'password_hash' => Hash::make(Str::random(64)), 'role' => $data['role'],
                'is_active' => false, 'created_by' => auth()->id(),
            ]);
            $this->saveProfile($user, $data);
            $this->syncRole($user, $data);
            $this->event($user, 'created', null, $data['role'], 'Team member account created.');

            return $user;
        });

        $mailSent = true;
        try {
            app(UserInvitationService::class)->send($user);
        } catch (\Throwable $exception) {
            $mailSent = false;
            Log::warning('Team member invitation email could not be sent.', ['user_id' => $user->id, 'message' => $exception->getMessage()]);
        }

        return redirect()->route('owner.team.show', $user)
            ->with('success', $mailSent ? 'Team member created. Invitation email sent.' : 'Team member created. Invitation email could not be sent; resend it after checking mail settings.');
    }

    public function show(User $team): View
    {
        $this->ensureTeamMember($team);
        $team->load(['teamProfile.warehouse', 'teamEvents' => fn ($query) => $query->with('changedBy')->latest()->limit(15)]);

        return view('company.owner.team.show', ['member' => $team]);
    }

    public function edit(User $team): View
    {
        $this->ensureTeamMember($team);
        $team->load('teamProfile');

        return view('company.owner.team.edit', $this->formData() + ['member' => $team]);
    }

    public function update(Request $request, User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);
        $data = $this->validated($request, $team);
        $oldRole = $team->role;

        DB::transaction(function () use ($team, $data, $oldRole) {
            $team->update(['name' => $data['name'], 'email' => $data['email'], 'phone' => $data['phone'] ?? null, 'role' => $data['role']]);
            $this->saveProfile($team, $data);
            $this->syncRole($team, $data);
            $this->event($team, $oldRole === $data['role'] ? 'profile_updated' : 'role_changed', $oldRole, $data['role'], $data['change_reason'] ?? 'Team profile updated.');
        });

        return redirect()->route('owner.team.show', $team)->with('success', 'Team member profile updated.');
    }

    public function access(Request $request, User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);
        $data = $request->validate([
            'is_active' => ['required', 'boolean'],
            'suspended_until' => ['nullable', 'date'],
            'reason' => ['required_if:is_active,0', 'nullable', 'string'],
        ]);
        $active = (bool) $data['is_active'];
        $team->update(['is_active' => $active]);
        $team->teamProfile()->update([
            'suspended_until' => $active ? null : ($data['suspended_until'] ?? null),
            'suspension_reason' => $active ? null : ($data['reason'] ?? null),
        ]);
        $this->event($team, $active ? 'activated' : 'suspended', $team->role, $team->role, $data['reason'] ?? 'Access restored.');

        return back()->with('success', $active ? 'Team member access restored.' : 'Team member access suspended.');
    }

    public function resendInvitation(User $team): RedirectResponse
    {
        $this->ensureTeamMember($team);

        try {
            app(UserInvitationService::class)->send($team);
        } catch (\Throwable $exception) {
            Log::warning('Team member invitation email could not be resent.', ['user_id' => $team->id, 'message' => $exception->getMessage()]);

            return back()->with('success', 'Invitation email could not be sent. Check mail settings.');
        }

        return back()->with('success', 'Invitation email sent.');
    }

    private function validated(Request $request, ?User $user = null): array
    {
        $allowedRoles = self::ACTIVE_ROLES;

        if ($user && in_array($user->role, self::COMING_SOON_ROLES, true)) {
            $allowedRoles[] = $user->role;
        }

        return $request->validate([
            'role' => ['required', Rule::in($allowedRoles)],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->where('tenant_id', $this->tenantId())->ignore($user?->id)],
            'phone' => ['nullable', 'string', 'max:50'],
            'employee_number' => ['required', 'string', 'max:50', Rule::unique('team_member_profiles')->where('tenant_id', $this->tenantId())->ignore($user?->teamProfile?->id)],
            'hire_date' => ['nullable', 'date'],
            'work_location' => ['nullable', 'string', 'max:255'],
            'warehouse_id' => ['nullable', Rule::exists('warehouses', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
            'workstation' => ['nullable', 'string', 'max:255'],
            'monthly_salary_reference' => ['nullable', 'numeric', 'min:0'],
            'approval_limit' => ['nullable', 'numeric', 'min:0'],
            'permissions' => ['nullable', 'array'],
            'permissions.*' => ['string', Rule::in($this->allPermissions())],
            'role_settings' => ['nullable', 'array'],
            'role_settings.access_profile_name' => ['nullable', 'string', 'max:80'],
            'role_settings.primary_limit' => ['nullable', 'string', 'max:120'],
            'shift_schedule' => ['nullable', 'array'],
            'training_completed' => ['nullable', 'array'],
            'training_completed.*' => ['string', Rule::in(['system_training', 'safety_training', 'role_certification'])],
            'notes' => ['nullable', 'string'],
            'change_reason' => ['nullable', 'string'],
        ]);
    }

    private function saveProfile(User $user, array $data): void
    {
        TeamMemberProfile::updateOrCreate(['user_id' => $user->id], [
            'id' => $user->teamProfile?->id ?? (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
            'employee_number' => $data['employee_number'], 'hire_date' => $data['hire_date'] ?? null,
            'work_location' => $data['work_location'] ?? null, 'warehouse_id' => $data['warehouse_id'] ?? null,
            'workstation' => $data['workstation'] ?? null, 'monthly_salary_reference' => $data['monthly_salary_reference'] ?? null,
            'approval_limit' => $data['approval_limit'] ?? 0, 'permissions' => array_values($data['permissions'] ?? []),
            'role_settings' => $data['role_settings'] ?? [], 'shift_schedule' => $data['shift_schedule'] ?? [],
            'training_completed' => array_values($data['training_completed'] ?? []), 'notes' => $data['notes'] ?? null,
            'created_by' => $user->teamProfile?->created_by ?? auth()->id(),
        ]);
    }

    private function syncRole(User $user, array $data): void
    {
        $profileName = trim((string) data_get($data, 'role_settings.access_profile_name'));
        $roleName = $profileName !== ''
            ? $profileName
            : ucwords(str_replace('_', ' ', $data['role'])).' access - '.$user->name;

        $role = Role::firstOrNew(['tenant_id' => $this->tenantId(), 'name' => 'user:'.$user->id]);
        if (! $role->exists) {
            $role->id = (string) Str::uuid();
        }
        $role->permissions = array_values($data['permissions'] ?? []);
        $role->save();
        $user->roles()->sync([$role->id]);

        $profile = $user->teamProfile()->first();
        if ($profile) {
            $settings = $profile->role_settings ?? [];
            $settings['access_profile_name'] = $profileName ?: $roleName;
            $settings['base_workspace'] = $data['role'];
            $profile->update(['role_settings' => $settings]);
        }
    }

    private function event(User $user, string $type, ?string $from, ?string $to, ?string $reason): void
    {
        TeamMemberEvent::create(['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'user_id' => $user->id, 'event_type' => $type, 'from_role' => $from, 'to_role' => $to, 'reason' => $reason, 'changed_by' => auth()->id()]);
    }

    private function formData(): array
    {
        return [
            'roles' => self::ROLES,
            'comingSoonRoles' => self::COMING_SOON_ROLES,
            'warehouses' => Warehouse::where('tenant_id', $this->tenantId())->orderBy('name')->get(),
            'operatingStations' => auth()->user()->tenant?->settings['operating_stations'] ?? [],
            'permissionGroups' => $this->permissionGroups(),
        ];
    }

    private function permissionGroups(): array
    {
        return [
            'Workspaces' => ['access_owner_workspace', 'access_dispatch_workspace', 'access_front_desk_workspace', 'access_finance_workspace', 'access_reports'],
            'Operations' => ['view_trips', 'assign_trips', 'cancel_trips', 'create_waybills', 'scan_barcodes', 'contact_drivers'],
            'Finance' => ['approve_expenses', 'collect_payments', 'generate_invoices', 'record_payments', 'reconcile_advances', 'view_financial_reports'],
            'Books' => ['view_books_module', 'manage_zoho_books', 'sync_records_to_zoho'],
            'Fleet' => ['manage_vehicles', 'manage_drivers', 'view_tracking', 'manage_customers'],
            'Warehouse' => ['adjust_inventory', 'transfer_stock', 'cycle_counts'],
            'Maintenance' => ['log_maintenance', 'track_components', 'schedule_service'],
            'Customs' => ['view_border_trips', 'upload_customs_documents', 'submit_customs', 'pay_duties'],
            'Reports' => ['view_operational_reports', 'view_tco_reports'],
        ];
    }

    private function allPermissions(): array
    {
        return collect($this->permissionGroups())->flatten()->values()->all();
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureTeamMember(User $user): void
    {
        abort_unless($user->tenant_id === $this->tenantId() && in_array($user->role, self::ROLES, true) && $user->teamProfile()->exists(), 404);
    }
}
