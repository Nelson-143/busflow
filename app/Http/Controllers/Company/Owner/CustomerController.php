<?php

namespace App\Http\Controllers\Company\Owner;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\CustomerEvent;
use App\Models\CustomerProfile;
use App\Models\RateCard;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $customers = Customer::with(['profile'])->withCount('shipmentOrders')
            ->where('tenant_id', $this->tenantId())
            ->when($request->filled('search'), fn ($query) => $query->where(function ($query) use ($request) {
                $query->where('name', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('phone', 'like', '%'.$request->search.'%');
            }))
            ->when($request->filled('type'), fn ($query) => $query->where('type', $request->type))
            ->latest()->paginate(12)->withQueryString();

        return view('company.owner.customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('company.owner.customers.create', $this->formData());
    }

    public function store(Request $request): RedirectResponse
    {
        [$customerData, $profileData] = $this->validated($request);

        $customer = DB::transaction(function () use ($customerData, $profileData) {
            $customer = Customer::create($customerData + ['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'created_by' => auth()->id()]);
            $profile = $this->saveProfile($customer, $profileData);
            if ($customer->type === 'company' && $customer->portal_access) {
                $this->ensurePortalUser($customer, $profile);
            }
            $this->event($customer, 'created', 'Customer account created.');

            return $customer;
        });

        return redirect()->route('owner.customers.show', $customer)->with('success', 'Customer account created.');
    }

    public function show(Customer $customer): View
    {
        $this->ensureTenant($customer);
        $customer->load(['profile.accountManager', 'profile.portalUser', 'rateCards' => fn ($query) => $query->latest('effective_from'), 'events' => fn ($query) => $query->latest()->limit(12), 'invoices' => fn ($query) => $query->latest('issue_date')->limit(8)])
            ->loadCount('shipmentOrders');

        return view('company.owner.customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        $this->ensureTenant($customer);

        $customer->load('profile');

        return view('company.owner.customers.edit', $this->formData() + compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $this->ensureTenant($customer);
        [$customerData, $profileData] = $this->validated($request);

        DB::transaction(function () use ($customer, $customerData, $profileData) {
            $customer->update($customerData);
            $profile = $this->saveProfile($customer, $profileData);
            if ($customer->type === 'company' && $customer->portal_access && !$profile->portal_user_id) {
                $this->ensurePortalUser($customer, $profile);
            }
            $this->event($customer, 'updated', 'Customer account updated.');
        });

        return redirect()->route('owner.customers.show', $customer)->with('success', 'Customer account updated.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $this->ensureTenant($customer);
        $customer->delete();

        return redirect()->route('owner.customers.index')->with('success', 'Customer archived.');
    }

    public function hold(Request $request, Customer $customer): RedirectResponse
    {
        $this->ensureTenant($customer);
        $data = $request->validate(['credit_hold_until' => ['required', 'date'], 'notes' => ['nullable', 'string']]);
        $customer->update(['credit_hold_until' => $data['credit_hold_until'], 'portal_access' => false]);
        $customer->profile()->update(['credit_hold_notes' => $data['notes'] ?? null]);
        $this->event($customer, 'credit_hold', $data['notes'] ?? 'Customer placed on credit hold.');

        return back()->with('success', 'Customer placed on hold and portal access suspended.');
    }

    public function releaseHold(Customer $customer): RedirectResponse
    {
        $this->ensureTenant($customer);
        $customer->update(['credit_hold_until' => null]);
        $customer->profile()->update(['credit_hold_notes' => null]);
        $this->event($customer, 'credit_released', 'Credit hold released.');

        return back()->with('success', 'Customer credit hold released.');
    }

    public function storeRateCard(Request $request, Customer $customer): RedirectResponse
    {
        $this->ensureTenant($customer);
        $data = $request->validate([
            'origin_region' => ['nullable', 'string', 'max:100'],
            'destination_region' => ['nullable', 'string', 'max:100'],
            'cargo_type' => ['required', Rule::in(['electronics', 'agriculture', 'construction', 'fuel', 'general'])],
            'rate_per_kg' => ['nullable', 'numeric', 'min:0'],
            'rate_per_km' => ['nullable', 'numeric', 'min:0'],
            'fuel_surcharge_percent' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'min_charge' => ['nullable', 'numeric', 'min:0'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
        ]);
        RateCard::create($data + ['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'customer_id' => $customer->id, 'created_by' => auth()->id()]);
        $this->event($customer, 'rate_card_created', 'Customer-specific rate card created.');

        return back()->with('success', 'Rate card added for this customer.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'type' => ['required', Rule::in(['company', 'individual'])],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'address' => ['nullable', 'string'],
            'tax_id' => ['nullable', 'string', 'max:100'],
            'credit_limit' => ['nullable', 'numeric', 'min:0'],
            'payment_terms_days' => ['nullable', 'integer', 'min:0', 'max:365'],
            'credit_rating' => ['nullable', Rule::in(['A', 'B', 'C', 'D'])],
            'credit_hold_until' => ['nullable', 'date'],
            'portal_access' => ['nullable', 'boolean'],
            'registration_number' => ['nullable', 'string', 'max:100'],
            'industry' => ['nullable', 'string', 'max:150'],
            'website' => ['nullable', 'string', 'max:255'],
            'contact_person' => ['nullable', 'string', 'max:255'],
            'contact_title' => ['nullable', 'string', 'max:255'],
            'alternative_phone' => ['nullable', 'string', 'max:50'],
            'address_line_1' => ['nullable', 'string', 'max:255'],
            'address_line_2' => ['nullable', 'string', 'max:255'],
            'city' => ['nullable', 'string', 'max:100'],
            'country' => ['nullable', 'string', 'max:100'],
            'postal_code' => ['nullable', 'string', 'max:50'],
            'default_origin' => ['nullable', 'string', 'max:255'],
            'default_destination' => ['nullable', 'string', 'max:255'],
            'preferred_carrier' => ['nullable', 'string', 'max:255'],
            'special_instructions' => ['nullable', 'string'],
            'payment_terms_type' => ['nullable', Rule::in(['prepaid', 'cod', 'net_15', 'net_30'])],
            'auto_hold_overdue' => ['nullable', 'boolean'],
            'allow_self_booking' => ['nullable', 'boolean'],
            'allow_live_tracking' => ['nullable', 'boolean'],
            'allow_document_upload' => ['nullable', 'boolean'],
            'account_manager_id' => ['nullable', Rule::exists('users', 'id')->where(fn ($query) => $query->where('tenant_id', $this->tenantId()))],
        ]);

        $data['portal_access'] = $request->boolean('portal_access');
        $profile = [
            'registration_number' => $data['registration_number'] ?? null,
            'industry' => $data['industry'] ?? null,
            'website' => $data['website'] ?? null,
            'contact_person' => $data['contact_person'] ?? null,
            'contact_title' => $data['contact_title'] ?? null,
            'alternative_phone' => $data['alternative_phone'] ?? null,
            'address_line_1' => $data['address_line_1'] ?? null,
            'address_line_2' => $data['address_line_2'] ?? null,
            'city' => $data['city'] ?? null,
            'country' => $data['country'] ?? null,
            'postal_code' => $data['postal_code'] ?? null,
            'default_origin' => $data['default_origin'] ?? null,
            'default_destination' => $data['default_destination'] ?? null,
            'preferred_carrier' => $data['preferred_carrier'] ?? null,
            'special_instructions' => $data['special_instructions'] ?? null,
            'payment_terms_type' => $data['payment_terms_type'] ?? 'prepaid',
            'auto_hold_overdue' => $request->boolean('auto_hold_overdue'),
            'allow_self_booking' => $request->boolean('allow_self_booking'),
            'allow_live_tracking' => $request->boolean('allow_live_tracking'),
            'allow_document_upload' => $request->boolean('allow_document_upload'),
            'account_manager_id' => $data['account_manager_id'] ?? null,
        ];
        $customer = collect($data)->only(['type', 'name', 'email', 'phone', 'address', 'tax_id', 'credit_limit', 'payment_terms_days', 'credit_rating', 'credit_hold_until', 'portal_access'])->all();
        if ($data['type'] === 'individual') {
            $customer['tax_id'] = null;
            $customer['credit_limit'] = 0;
            $customer['payment_terms_days'] = 0;
            $customer['credit_hold_until'] = null;
            $customer['portal_access'] = false;
            $profile['payment_terms_type'] = 'prepaid';
            $profile['allow_self_booking'] = false;
            $profile['allow_document_upload'] = false;
        }

        return [$customer, $profile];
    }

    private function saveProfile(Customer $customer, array $data): CustomerProfile
    {
        return CustomerProfile::updateOrCreate(['customer_id' => $customer->id], $data + [
            'id' => $customer->profile?->id ?? (string) Str::uuid(),
            'tenant_id' => $this->tenantId(),
            'created_by' => $customer->profile?->created_by ?? auth()->id(),
        ]);
    }

    private function ensurePortalUser(Customer $customer, CustomerProfile $profile): void
    {
        if (!$customer->email) {
            return;
        }
        $user = User::where('tenant_id', $this->tenantId())->where('email', $customer->email)->first();
        if ($user && !in_array($user->role, ['b2b_client', 'b2c_customer', 'customer'], true)) {
            $this->event($customer, 'portal_disabled', 'Portal account not linked because the email belongs to an internal team member.');
            return;
        }
        $user = $user ?: User::create([
            'id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(),
            'name' => $profile->contact_person ?: $customer->name, 'email' => $customer->email,
            'phone' => $customer->phone, 'password_hash' => Hash::make(Str::password(12)),
            'role' => 'b2b_client', 'is_active' => true, 'created_by' => auth()->id(),
        ]);
        $profile->update(['portal_user_id' => $user->id, 'portal_welcome_sent' => true]);
        $this->event($customer, 'portal_enabled', 'Client portal account prepared.');
    }

    private function event(Customer $customer, string $type, ?string $notes = null): void
    {
        CustomerEvent::create(['id' => (string) Str::uuid(), 'tenant_id' => $this->tenantId(), 'customer_id' => $customer->id, 'event_type' => $type, 'notes' => $notes, 'created_by' => auth()->id()]);
    }

    private function formData(): array
    {
        return [
            'accountManagers' => User::where('tenant_id', $this->tenantId())
                ->whereIn('role', ['company_admin', 'dispatcher', 'accountant'])
                ->orderBy('name')->get(),
        ];
    }

    private function tenantId(): string
    {
        abort_unless(auth()->user()->tenant_id, 403);
        return auth()->user()->tenant_id;
    }

    private function ensureTenant(Customer $customer): void
    {
        abort_unless($customer->tenant_id === $this->tenantId(), 404);
    }
}
