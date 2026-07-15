<?php

namespace App\Http\Controllers\Admin;

use App\Models\Tenant;
use App\Models\SubscriptionPlan;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\Request;

class TenantCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup(): void
    {
        CRUD::setModel(Tenant::class);
        CRUD::setRoute(config('backpack.base.route_prefix').'/tenant');
        CRUD::setEntityNameStrings('tenant', 'tenants');
    }

    public function index()
    {
        return redirect(backpack_url('tenants'));
    }

    public function plainIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $tenants = Tenant::query()
            ->withCount([
                'users',
                'vehicles',
                'subscriptionPayments as pending_subscription_payments_count' => fn ($query) => $query->where('status', 'pending'),
            ])
            ->with(['subscriptionPayments' => fn ($query) => $query->with('subscriptionPlan')->latest()])
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('slug', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('phone', 'like', "%{$search}%")
                        ->orWhere('subscription_plan', 'like', "%{$search}%")
                        ->orWhere('subscription_status', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.tenants.index', [
            'title' => 'Tenants',
            'tenants' => $tenants,
            'planOptions' => $this->planOptions(),
            'search' => $search,
        ]);
    }

    protected function setupListOperation(): void
    {
        CRUD::addClause('withCount', [
            'users',
            'vehicles',
            'subscriptionPayments as pending_subscription_payments_count' => fn ($query) => $query->where('status', 'pending'),
        ]);
        CRUD::addClause('with', ['subscriptionPayments' => fn ($query) => $query->latest(), 'subscriptionPayments.subscriptionPlan']);
        CRUD::addClause('latest');

        CRUD::column('name')->label('Company');
        CRUD::column('slug')->label('Subdomain');
        CRUD::addColumn([
            'name' => 'subscription_plan_display',
            'label' => 'Tenant Plan',
            'type' => 'closure',
            'function' => fn (Tenant $tenant) => e($tenant->custom_plan_name ?: $this->planOptions()[$tenant->subscription_plan] ?? $tenant->subscription_plan),
            'escaped' => false,
        ]);
        CRUD::column('subscription_status')->label('Tenant Status');
        CRUD::addColumn([
            'name' => 'pending_subscription_payments_count',
            'label' => 'Pending Proofs',
            'type' => 'closure',
            'function' => function (Tenant $tenant) {
                $count = (int) ($tenant->pending_subscription_payments_count ?? 0);
                $class = $count > 0 ? 'badge badge-warning' : 'badge badge-secondary';

                return '<span class="'.$class.'">'.$count.'</span>';
            },
            'escaped' => false,
        ]);
        CRUD::addColumn([
            'name' => 'subscription_review',
            'label' => 'Subscription Review',
            'type' => 'closure',
            'function' => function (Tenant $tenant) {
                $payment = $tenant->subscriptionPayments->first();

                if (!$payment) {
                    return '<span class="text-muted">No payments</span>';
                }

                $reviewUrl = backpack_url('subscription-payment/'.$payment->getKey().'/show');
                $approveUrl = backpack_url('subscription-payment/'.$payment->getKey().'/approve');
                $proof = data_get($payment->provider_payload, 'proof_path');
                $proofLink = $proof ? '<a href="'.e(route('admin.subscription-payment.proof', $payment)).'" target="_blank">Proof</a>' : '<span class="text-muted">No proof file</span>';

                if ($payment->status !== 'pending') {
                    return '<a href="'.e($reviewUrl).'">'.e(ucfirst($payment->status)).'</a><br>'.$proofLink;
                }

                return '<a href="'.e($reviewUrl).'">Review pending</a><br>'
                    .$proofLink
                    .'<form method="POST" action="'.e($approveUrl).'" class="mt-1" onsubmit="return confirm(\'Approve this subscription payment and activate the tenant?\')">'
                    .csrf_field()
                    .'<button class="btn btn-sm btn-success" type="submit">Approve</button>'
                    .'</form>';
            },
            'escaped' => false,
        ]);
        CRUD::column('users_count')->label('Users')->type('number');
        CRUD::column('vehicles_count')->label('Vehicles')->type('number');
        CRUD::column('is_active')->label('Active')->type('boolean');
        CRUD::column('trial_ends_at')->label('Trial Ends')->type('datetime');
        CRUD::column('grace_ends_at')->label('Grace Ends')->type('datetime');
        CRUD::column('subscription_expires_at')->label('Subscription Expiry')->type('datetime');
        CRUD::column('created_at')->label('Joined')->type('datetime');
    }

    protected function setupShowOperation(): void
    {
        CRUD::addColumn(['name' => 'name', 'label' => 'Company Name']);
        CRUD::addColumn(['name' => 'slug', 'label' => 'Subdomain']);
        CRUD::addColumn(['name' => 'email', 'label' => 'Email']);
        CRUD::addColumn(['name' => 'phone', 'label' => 'Phone']);
        CRUD::addColumn(['name' => 'address', 'label' => 'Address']);
        CRUD::addColumn(['name' => 'country', 'label' => 'Country']);
        CRUD::addColumn(['name' => 'tax_id', 'label' => 'Tax ID']);
        CRUD::addColumn(['name' => 'subscription_plan', 'label' => 'Plan']);
        CRUD::addColumn(['name' => 'subscription_status', 'label' => 'Subscription Status']);
        CRUD::addColumn(['name' => 'billing_cycle', 'label' => 'Billing Cycle']);
        CRUD::addColumn(['name' => 'trial_ends_at', 'label' => 'Trial Ends', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'grace_ends_at', 'label' => 'Grace Ends', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'subscription_expires_at', 'label' => 'Subscription Expiry', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'custom_plan_name', 'label' => 'Custom Plan']);
        CRUD::addColumn(['name' => 'is_active', 'label' => 'Active', 'type' => 'boolean']);
        CRUD::addColumn([
            'name' => 'usage_summary',
            'label' => 'Usage Metrics',
            'type' => 'closure',
            'function' => function (Tenant $tenant) {
                return sprintf(
                    'Users: %s | Vehicles: %s | Drivers: %s | Trips: %s',
                    $tenant->users()->count(),
                    $tenant->vehicles()->count(),
                    $tenant->drivers()->count(),
                    $tenant->trips()->count()
                );
            },
        ]);
    }

    protected function setupCreateOperation(): void
    {
        CRUD::setValidation([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255', 'unique:tenants,slug'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subscription_plan' => ['required', 'string', 'max:100'],
            'subscription_status' => ['required', 'in:trialing,active,past_due,grace_period,suspended,cancelled'],
            'billing_cycle' => ['required', 'in:monthly,annual'],
            'grace_days' => ['required', 'integer', 'min:0', 'max:60'],
            'trial_ends_at' => ['nullable', 'date'],
            'grace_ends_at' => ['nullable', 'date'],
            'subscription_expires_at' => ['nullable', 'date'],
            'custom_plan_name' => ['nullable', 'string', 'max:255'],
            'custom_monthly_price' => ['nullable', 'numeric', 'min:0'],
            'custom_annual_price' => ['nullable', 'numeric', 'min:0'],
            'custom_plan_features' => ['nullable', 'json'],
            'settings' => ['nullable', 'json'],
        ]);

        $this->setupFormFields();
    }

    protected function setupUpdateOperation(): void
    {
        CRUD::setValidation([
            'name' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:50'],
            'subscription_plan' => ['required', 'string', 'max:100'],
            'subscription_status' => ['required', 'in:trialing,active,past_due,grace_period,suspended,cancelled'],
            'billing_cycle' => ['required', 'in:monthly,annual'],
            'grace_days' => ['required', 'integer', 'min:0', 'max:60'],
            'trial_ends_at' => ['nullable', 'date'],
            'grace_ends_at' => ['nullable', 'date'],
            'subscription_expires_at' => ['nullable', 'date'],
            'custom_plan_name' => ['nullable', 'string', 'max:255'],
            'custom_monthly_price' => ['nullable', 'numeric', 'min:0'],
            'custom_annual_price' => ['nullable', 'numeric', 'min:0'],
            'custom_plan_features' => ['nullable', 'json'],
            'settings' => ['nullable', 'json'],
        ]);

        $this->setupFormFields();
    }

    private function setupFormFields(): void
    {
        $entry = $this->crud->getCurrentEntry();

        CRUD::field('name')->label('Company Name');
        CRUD::field('slug')->label('Subdomain')->hint('Leave blank to auto-generate from the company name.');
        CRUD::field('email')->label('Email Address');
        CRUD::field('phone')->label('Phone Number');
        CRUD::field('address')->type('textarea')->label('Address');
        CRUD::field('country')->label('Country Code')->default('TZ');
        CRUD::field('tax_id')->label('Tax ID');
        CRUD::field('subscription_plan')->type('select_from_array')->label('Subscription Plan')->options($this->planOptions())->default('flow_start')->hint('Use Flow Custom when this tenant has custom pricing, limits, or features below.');
        CRUD::field('subscription_status')->type('select_from_array')->label('Subscription Status')->options([
            'trialing' => 'Trialing',
            'active' => 'Active',
            'past_due' => 'Past due',
            'grace_period' => 'Grace period',
            'suspended' => 'Suspended',
            'cancelled' => 'Cancelled',
        ])->default('trialing');
        CRUD::field('billing_cycle')->type('select_from_array')->label('Billing Cycle')->options([
            'monthly' => 'Monthly',
            'annual' => 'Annual',
        ])->default('monthly');
        CRUD::field('grace_days')->type('number')->label('Grace Days')->default(5);
        CRUD::field('trial_ends_at')->type('datetime')->label('Trial Ends')->hint('Leave blank to use the default 7-day trial for new tenants.');
        CRUD::field('grace_ends_at')->type('datetime')->label('Grace Ends');
        CRUD::field('subscription_expires_at')->type('datetime')->label('Paid Until');
        CRUD::field('custom_plan_name')->label('Custom Plan Name')->hint('Optional tenant-specific plan label.');
        CRUD::field('custom_monthly_price')->type('number')->attributes(['step' => '0.01', 'min' => 0])->label('Custom Monthly Price');
        CRUD::field('custom_annual_price')->type('number')->attributes(['step' => '0.01', 'min' => 0])->label('Custom Annual Price');
        CRUD::addField([
            'name' => 'custom_plan_features',
            'type' => 'textarea',
            'label' => 'Custom Plan Features JSON',
            'value' => old('custom_plan_features', $entry ? json_encode($entry->custom_plan_features ?? [], JSON_PRETTY_PRINT) : null),
            'hint' => 'Optional JSON list or object for tenant-specific features.',
        ]);
        CRUD::field('is_active')->type('checkbox')->label('Active')->default(true);
        CRUD::addField([
            'name' => 'settings',
            'type' => 'textarea',
            'label' => 'Settings JSON',
            'value' => old('settings', $entry ? json_encode($entry->settings ?? [], JSON_PRETTY_PRINT) : null),
            'hint' => 'Optional platform settings as valid JSON.',
        ]);
    }

    private function planOptions(): array
    {
        $planKeys = ['flow_start', 'flow_scale', 'flow_core', 'flow_custom'];
        $plans = SubscriptionPlan::query()
            ->where('is_active', true)
            ->whereIn('key', $planKeys)
            ->orderByRaw("FIELD(`key`, 'flow_start', 'flow_scale', 'flow_core', 'flow_custom')")
            ->pluck('name', 'key')
            ->toArray();

        return $plans ?: [
            'flow_start' => 'Flow Start',
            'flow_scale' => 'Flow Scale',
            'flow_core' => 'Flow Core',
            'flow_custom' => 'Flow Custom',
        ];
    }
}
