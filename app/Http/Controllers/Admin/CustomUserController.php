<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Tenant;
use App\Models\User;
use App\Services\UserInvitationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomUserController extends Controller
{
    private const ROLES = [
        'company_admin',
        'dispatcher',
        'front_desk_clerk',
        'driver',
    ];

    public function index()
    {
        return view('admin.users.index', [
            'users' => User::with('tenant')->latest()->get(),
            'title' => 'User Management',
        ]);
    }

    public function create()
    {
        return view('admin.users.create', [
            'title' => 'Invite User',
            'tenants' => Tenant::orderBy('name')->get(),
            'roles' => self::ROLES,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'tenant_id' => ['required', Rule::exists('tenants', 'id')],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', Rule::unique('users')->where(fn ($query) => $query->where('tenant_id', $request->tenant_id))],
            'phone' => ['nullable', 'string', 'max:50'],
            'role' => ['required', Rule::in(self::ROLES)],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $user = User::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $data['tenant_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'password_hash' => Hash::make(Str::random(64)),
            'role' => $data['role'],
            'is_active' => false,
            'created_by' => null,
        ]);

        $mailSent = $this->sendInvitation($user);

        return redirect(url(config('backpack.base.route_prefix').'/custom-users/'.$user->id))
            ->with('success', $mailSent ? 'User created and invitation email sent.' : 'User created, but invitation email could not be sent.');
    }

    public function show(string $id)
    {
        return view('admin.users.show', [
            'user' => User::with(['tenant.subscriptionPayments' => fn ($query) => $query->latest()->limit(5), 'tenant.subscriptionPayments.subscriptionPlan'])->findOrFail($id),
            'title' => 'User Details',
        ]);
    }

    public function updateSubscription(Request $request, string $id)
    {
        $user = User::findOrFail($id);
        $user->tenant?->update($request->validate([
            'subscription_plan' => ['required', 'in:flow_start,flow_scale,flow_core,flow_custom'],
            'subscription_status' => ['required', 'in:trialing,active,past_due,grace_period,suspended,cancelled'],
            'custom_plan_name' => ['nullable', 'string', 'max:255'],
            'custom_monthly_price' => ['nullable', 'numeric', 'min:0'],
            'custom_annual_price' => ['nullable', 'numeric', 'min:0'],
            'subscription_expires_at' => ['nullable', 'date'],
        ]));

        return back()->with('success', 'Tenant subscription updated successfully.');
    }

    public function toggleAccess(string $id)
    {
        $user = User::findOrFail($id);
        $user->forceFill(['is_active' => ! $user->is_active])->save();

        return back()->with('success', $user->is_active ? 'User enabled successfully.' : 'User disabled successfully.');
    }

    public function resendInvitation(string $id)
    {
        $user = User::findOrFail($id);
        $mailSent = $this->sendInvitation($user);

        return back()->with('success', $mailSent ? 'Invitation email sent.' : 'Invitation email could not be sent. Check mail settings.');
    }

    private function sendInvitation(User $user): bool
    {
        try {
            app(UserInvitationService::class)->send($user);
            return true;
        } catch (\Throwable $exception) {
            Log::warning('User invitation email could not be sent.', [
                'user_id' => $user->id,
                'error' => $exception->getMessage(),
            ]);
            return false;
        }
    }
}
