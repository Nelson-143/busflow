<?php

namespace App\Http\Controllers\Admin;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;
use App\Support\SubscriptionLifecycle;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SubscriptionPaymentCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation {
        store as traitStore;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation {
        update as traitUpdate;
    }
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;

    public function setup(): void
    {
        CRUD::setModel(Payment::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/subscription-payment');
        CRUD::setEntityNameStrings('subscription payment', 'subscription payments');
    }

    public function index()
    {
        return redirect(backpack_url('subscription-payments'));
    }

    public function plainIndex(Request $request)
    {
        $search = trim((string) $request->query('search', ''));

        $payments = $this->subscriptionPaymentQuery()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('transaction_reference', 'like', "%{$search}%")
                        ->orWhere('status', 'like', "%{$search}%")
                        ->orWhere('billing_cycle', 'like', "%{$search}%")
                        ->orWhereHas('tenant', fn ($tenantQuery) => $tenantQuery->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('subscriptionPlan', fn ($planQuery) => $planQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.subscription-payments.index', [
            'title' => 'Subscription Payments',
            'payments' => $payments,
            'search' => $search,
        ]);
    }

    public function plainShow(Payment $payment)
    {
        abort_unless($payment->payment_type === 'subscription' || $payment->subscription_plan_id, 404);

        $payment->loadMissing(['tenant', 'subscriptionPlan', 'recordedBy']);

        return view('admin.subscription-payments.show', [
            'title' => 'Subscription Payment',
            'payment' => $payment,
        ]);
    }

    public function proof(Payment $payment)
    {
        abort_unless($payment->payment_type === 'subscription' || $payment->subscription_plan_id, 404);

        $path = data_get($payment->provider_payload, 'proof_path');
        abort_if(blank($path), 404);

        $path = ltrim(str_replace('\\', '/', (string) $path), '/');
        $path = Str::after($path, 'storage/');
        $path = Str::after($path, 'public/');

        abort_unless(Storage::disk('public')->exists($path), 404);

        return Storage::disk('public')->response($path);
    }

    protected function setupListOperation(): void
    {
        CRUD::addClause('where', function ($query) {
            $query->where('payment_type', 'subscription')
                ->orWhereNotNull('subscription_plan_id');
        });
        CRUD::addClause('with', ['tenant', 'subscriptionPlan']);
        CRUD::addClause('latest');

        CRUD::column('created_at')->label('Submitted')->type('datetime');
        CRUD::column('tenant.name')->label('Tenant');
        CRUD::column('subscriptionPlan.name')->label('Plan');
        CRUD::column('billing_cycle')->label('Cycle');
        CRUD::column('amount')->label('Amount')->type('number')->decimals(2);
        CRUD::column('currency')->label('Currency');
        CRUD::column('transaction_reference')->label('Payer Phone');
        CRUD::column('status')->label('Status');
        CRUD::addColumn([
            'name' => 'payment_proof',
            'label' => 'Proof',
            'type' => 'closure',
            'function' => function (Payment $payment) {
                $proof = data_get($payment->provider_payload, 'proof_path');
                $message = Str::limit((string) data_get($payment->provider_payload, 'payment_message', ''), 42);
                $proofLink = $proof ? '<a href="' . e(route('admin.subscription-payment.proof', $payment)) . '" target="_blank">Open proof</a>' : '<span class="text-muted">No file</span>';

                return $proofLink . ($message ? '<div class="small text-muted">' . e($message) . '</div>' : '');
            },
            'escaped' => false,
        ]);
        CRUD::addColumn([
            'name' => 'approval_action',
            'label' => 'Action',
            'type' => 'closure',
            'function' => function (Payment $payment) {
                if ($payment->status !== 'pending') {
                    return '<span class="text-muted">Reviewed</span>';
                }

                $url = backpack_url('subscription-payment/'.$payment->getKey().'/approve');

                return '<form method="POST" action="' . e($url) . '" onsubmit="return confirm(\'Approve this subscription payment and activate the tenant?\')">'
                    . csrf_field()
                    . '<button class="btn btn-sm btn-success" type="submit">Approve</button>'
                    . '</form>';
            },
            'escaped' => false,
        ]);
        CRUD::column('period_ends_at')->label('Paid Until')->type('date');
    }

    protected function setupShowOperation(): void
    {
        CRUD::addClause('where', function ($query) {
            $query->where('payment_type', 'subscription')
                ->orWhereNotNull('subscription_plan_id');
        });
        CRUD::addClause('with', ['tenant', 'subscriptionPlan', 'recordedBy']);

        CRUD::addColumn(['name' => 'tenant.name', 'label' => 'Tenant']);
        CRUD::addColumn(['name' => 'subscriptionPlan.name', 'label' => 'Plan']);
        CRUD::addColumn(['name' => 'billing_cycle', 'label' => 'Billing Cycle']);
        CRUD::addColumn(['name' => 'amount', 'label' => 'Amount', 'type' => 'number', 'decimals' => 2]);
        CRUD::addColumn(['name' => 'currency', 'label' => 'Currency']);
        CRUD::addColumn(['name' => 'method', 'label' => 'Method']);
        CRUD::addColumn(['name' => 'transaction_reference', 'label' => 'Payer Phone / Reference']);
        CRUD::addColumn(['name' => 'status', 'label' => 'Status']);
        CRUD::addColumn(['name' => 'paid_at', 'label' => 'Paid At', 'type' => 'datetime']);
        CRUD::addColumn(['name' => 'period_starts_at', 'label' => 'Period Starts', 'type' => 'date']);
        CRUD::addColumn(['name' => 'period_ends_at', 'label' => 'Period Ends', 'type' => 'date']);
        CRUD::addColumn([
            'name' => 'provider_payload',
            'label' => 'Payment Proof',
            'type' => 'closure',
            'function' => function (Payment $payment) {
                $message = data_get($payment->provider_payload, 'payment_message', 'No message provided.');
                $proof = data_get($payment->provider_payload, 'proof_path');
                $proofLink = $proof ? '<br><a href="' . e(route('admin.subscription-payment.proof', $payment)) . '" target="_blank">Open uploaded proof</a>' : '';

                return e($message) . $proofLink;
            },
            'escaped' => false,
        ]);
        CRUD::addColumn(['name' => 'admin_notes', 'label' => 'Admin Notes']);
        CRUD::addColumn(['name' => 'recordedBy.name', 'label' => 'Recorded By']);
    }

    protected function setupCreateOperation(): void
    {
        CRUD::setValidation($this->validationRules());
        $this->setupFormFields();
    }

    protected function setupUpdateOperation(): void
    {
        CRUD::setValidation($this->validationRules());
        $this->setupFormFields();
    }

    public function store()
    {
        request()->merge([
            'id' => request('id') ?: (string) Str::uuid(),
            'payment_type' => 'subscription',
            'recorded_by' => backpack_user()?->id,
        ]);

        $response = $this->traitStore();
        $this->activateIfCompleted($this->crud->entry);

        return $response;
    }

    public function update()
    {
        request()->merge([
            'payment_type' => 'subscription',
            'recorded_by' => backpack_user()?->id,
        ]);

        $response = $this->traitUpdate();
        $this->activateIfCompleted($this->crud->entry);

        return $response;
    }

    public function approve(Payment $payment): RedirectResponse
    {
        abort_unless($payment->payment_type === 'subscription' || $payment->subscription_plan_id, 404);

        $payment->loadMissing(['tenant', 'subscriptionPlan']);

        if (!$payment->tenant || !$payment->subscriptionPlan) {
            return back()->with('error', 'This payment is missing a tenant or subscription plan.');
        }

        app(SubscriptionLifecycle::class)->activateFromPayment(
            $payment->tenant,
            $payment->subscriptionPlan,
            $payment,
            $payment->billing_cycle ?: 'monthly'
        );

        return back()->with('success', 'Subscription payment approved and tenant activated.');
    }

    private function setupFormFields(): void
    {
        CRUD::field('tenant_id')->type('select')->label('Tenant')->entity('tenant')->model(Tenant::class)->attribute('name');
        CRUD::field('subscription_plan_id')->type('select')->label('Plan')->entity('subscriptionPlan')->model(SubscriptionPlan::class)->attribute('name');
        CRUD::field('payment_type')->type('hidden')->value('subscription');
        CRUD::field('billing_cycle')->type('select_from_array')->label('Billing Cycle')->options([
            'monthly' => 'Monthly',
            'annual' => 'Annual',
        ])->default('monthly');
        CRUD::field('amount')->type('number')->attributes(['step' => '0.01', 'min' => 0])->label('Amount');
        CRUD::field('currency')->type('select_from_array')->options([
            'TZS' => 'TZS',
            'KES' => 'KES',
            'UGX' => 'UGX',
            'RWF' => 'RWF',
            'USD' => 'USD',
        ])->default('TZS');
        CRUD::field('method')->type('select_from_array')->options([
            'mpesa' => 'M-Pesa',
            'tigopesa' => 'Tigo Pesa',
            'airtel_money' => 'Airtel Money',
            'bank_transfer' => 'Bank transfer',
            'card' => 'Card',
            'flutterwave' => 'Flutterwave',
            'paystack' => 'Paystack',
            'cash' => 'Cash',
        ])->default('mpesa');
        CRUD::field('transaction_reference')->label('Payer Phone / Reference');
        CRUD::field('status')->type('select_from_array')->options([
            'pending' => 'Pending',
            'completed' => 'Completed',
            'failed' => 'Failed',
            'refunded' => 'Refunded',
        ])->default('pending');
        CRUD::field('paid_at')->type('datetime')->label('Paid At');
        CRUD::field('period_starts_at')->type('date')->label('Period Starts');
        CRUD::field('period_ends_at')->type('date')->label('Period Ends');
        $entry = $this->crud->getCurrentEntry();
        CRUD::addField([
            'name' => 'provider_payload',
            'type' => 'textarea',
            'label' => 'Provider Payload JSON',
            'value' => old('provider_payload', $entry ? json_encode($entry->provider_payload ?? [], JSON_PRETTY_PRINT) : null),
            'hint' => 'Payment proof details. Leave as JSON when editing submitted proof.',
        ]);
        CRUD::field('admin_notes')->type('textarea')->label('Admin Notes');
    }

    private function validationRules(): array
    {
        return [
            'tenant_id' => ['required', 'exists:tenants,id'],
            'subscription_plan_id' => ['required', 'exists:subscription_plans,id'],
            'billing_cycle' => ['required', 'in:monthly,annual'],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'in:TZS,KES,UGX,RWF,USD'],
            'method' => ['required', 'in:mpesa,tigopesa,airtel_money,bank_transfer,card,flutterwave,paystack,cash'],
            'status' => ['required', 'in:pending,completed,failed,refunded'],
            'paid_at' => ['nullable', 'date'],
            'period_starts_at' => ['nullable', 'date'],
            'period_ends_at' => ['nullable', 'date'],
            'provider_payload' => ['nullable', 'json'],
            'admin_notes' => ['nullable', 'string'],
        ];
    }

    private function activateIfCompleted(?Payment $payment): void
    {
        if (!$payment || $payment->payment_type !== 'subscription' || $payment->status !== 'completed') {
            return;
        }

        $payment->loadMissing(['tenant', 'subscriptionPlan']);

        if (!$payment->tenant || !$payment->subscriptionPlan) {
            return;
        }

        app(SubscriptionLifecycle::class)->activateFromPayment(
            $payment->tenant,
            $payment->subscriptionPlan,
            $payment,
            $payment->billing_cycle ?: 'monthly'
        );
    }

    private function subscriptionPaymentQuery()
    {
        return Payment::query()
            ->with(['tenant', 'subscriptionPlan'])
            ->where(function ($query) {
                $query->where('payment_type', 'subscription')
                    ->orWhereNotNull('subscription_plan_id');
            });
    }
}
