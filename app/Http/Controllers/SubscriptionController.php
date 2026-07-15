<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Support\SubscriptionLifecycle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class SubscriptionController extends Controller
{
    public function index(): View
    {
        $tenant = app(SubscriptionLifecycle::class)->refresh(auth()->user()->tenant);
        $plans = SubscriptionPlan::where('is_active', true)
            ->whereIn('key', $this->planKeys())
            ->orderByRaw("FIELD(`key`, 'flow_start', 'flow_scale', 'flow_core', 'flow_custom')")
            ->get()
            ->filter(fn (SubscriptionPlan $plan) => $plan->key !== 'flow_custom' || $this->tenantCanSeeCustomPlan($tenant))
            ->values();

        return view('subscriptions.index', [
            'plans' => $plans,
            'tenant' => $tenant,
            'payments' => Payment::with('subscriptionPlan')
                ->where('tenant_id', $tenant->id)
                ->where(fn ($query) => $query->where('payment_type', 'subscription')->orWhereNotNull('subscription_plan_id'))
                ->latest()
                ->limit(20)
                ->get(),
        ]);
    }

    public function pay(Request $request, int $subscriptionId): View
    {
        $tenant = app(SubscriptionLifecycle::class)->refresh(auth()->user()->tenant);
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($subscriptionId);
        $this->authorizePlanForTenant($tenant, $plan);
        $cycle = $request->query('cycle') === 'annual' ? 'annual' : 'monthly';
        $quote = $this->paymentQuote($tenant, $plan, $cycle);

        return view('subscriptions.pay', [
            'subscription' => $plan,
            'tenant' => $tenant,
            'cycle' => $cycle,
            'amount' => $quote['payable_amount'],
            'quote' => $quote,
            'displayName' => $tenant->custom_plan_name && $tenant->subscription_plan === $plan->key ? $tenant->custom_plan_name : $plan->name,
        ]);
    }

    public function processPayment(Request $request, int $subscriptionId): RedirectResponse
    {
        $tenant = auth()->user()->tenant;
        $plan = SubscriptionPlan::where('is_active', true)->findOrFail($subscriptionId);
        $this->authorizePlanForTenant($tenant, $plan);

        $data = $request->validate([
            'billing_cycle' => ['required', 'in:monthly,annual'],
            'payment_message' => ['required', 'string', 'min:5', 'max:500'],
            'payer_phone' => ['required', 'string', 'max:30'],
            'payment_screenshot' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        $quote = $this->paymentQuote($tenant, $plan, $data['billing_cycle']);
        $proofPath = $request->hasFile('payment_screenshot')
            ? $request->file('payment_screenshot')->store('subscription-payments', 'public')
            : null;

        Payment::create([
            'id' => (string) Str::uuid(),
            'tenant_id' => $tenant->id,
            'invoice_id' => null,
            'subscription_plan_id' => $plan->id,
            'payment_type' => 'subscription',
            'billing_cycle' => $data['billing_cycle'],
            'amount' => $quote['payable_amount'],
            'currency' => 'TZS',
            'method' => 'mpesa',
            'transaction_reference' => $data['payer_phone'],
            'provider_payload' => [
                'payment_message' => $data['payment_message'],
                'proof_path' => $proofPath,
                'submitted_by' => auth()->id(),
                'billing_intent' => $quote['intent'],
                'base_amount' => $quote['base_amount'],
                'credit_amount' => $quote['credit_amount'],
                'credit_note' => $quote['credit_note'],
                'current_plan' => $quote['current_plan'],
                'target_plan' => $plan->key,
            ],
            'status' => 'pending',
            'paid_at' => now(),
        ]);

        return redirect()->route('subscriptions.index')
            ->with('success', 'Payment proof submitted. Your plan will activate after admin approval.');
    }

    public function invoice(Payment $payment): View
    {
        $tenant = auth()->user()->tenant;

        abort_unless(
            $tenant
            && $payment->tenant_id === $tenant->id
            && ($payment->payment_type === 'subscription' || $payment->subscription_plan_id)
            && $payment->status === 'completed',
            404
        );

        $payment->loadMissing(['subscriptionPlan', 'tenant']);

        return view('subscriptions.invoice', [
            'payment' => $payment,
            'tenant' => $tenant,
            'planName' => $payment->subscriptionPlan?->name ?? Str::headline($tenant->subscription_plan),
        ]);
    }

    private function planAmount($tenant, SubscriptionPlan $plan, string $cycle): float
    {
        return $this->paymentQuote($tenant, $plan, $cycle)['payable_amount'];
    }

    private function paymentQuote($tenant, SubscriptionPlan $plan, string $cycle): array
    {
        $baseAmount = $this->planPrice($tenant, $plan, $cycle);
        $currentPlan = $tenant?->subscription_plan;
        $intent = $currentPlan === $plan->key ? 'renewal' : 'new_subscription';
        $creditAmount = 0.0;
        $creditNote = null;

        if ($tenant && $currentPlan && $currentPlan !== $plan->key) {
            $intent = 'plan_change';

            $currentPlanModel = SubscriptionPlan::query()
                ->where('key', $currentPlan)
                ->where('is_active', true)
                ->first();

            if (
                $tenant->subscription_status === 'active'
                && $tenant->subscription_expires_at
                && $tenant->subscription_expires_at->isFuture()
                && $currentPlanModel
            ) {
                $periodStart = $this->currentPaidPeriodStart($tenant);
                $periodEnd = $tenant->subscription_expires_at;
                $totalSeconds = max(1, $periodStart->diffInSeconds($periodEnd, false));
                $remainingSeconds = max(0, now()->diffInSeconds($periodEnd, false));
                $remainingRatio = min(1, $remainingSeconds / $totalSeconds);

                if ($remainingRatio >= 0.5) {
                    $currentAmount = $this->planPrice($tenant, $currentPlanModel, $tenant->billing_cycle ?: $cycle);
                    $creditAmount = round($currentAmount * $remainingRatio, 2);
                    $creditNote = 'Unused paid time credited because more than half of the current subscription period remains.';
                } else {
                    $creditNote = 'No upgrade credit applied because less than half of the current subscription period remains.';
                }
            }
        }

        $payableAmount = max(0, round($baseAmount - $creditAmount, 2));

        return [
            'intent' => $intent,
            'base_amount' => round($baseAmount, 2),
            'credit_amount' => $creditAmount,
            'payable_amount' => $payableAmount,
            'credit_note' => $creditNote,
            'current_plan' => $currentPlan,
        ];
    }

    private function planPrice($tenant, SubscriptionPlan $plan, string $cycle): float
    {
        if ($tenant && $tenant->subscription_plan === $plan->key) {
            $customAmount = $cycle === 'annual' ? $tenant->custom_annual_price : $tenant->custom_monthly_price;

            if ($customAmount !== null) {
                return (float) $customAmount;
            }
        }

        return (float) ($cycle === 'annual' ? $plan->annual_price : $plan->monthly_price);
    }

    private function currentPaidPeriodStart($tenant)
    {
        $lastCompletedPayment = Payment::query()
            ->where('tenant_id', $tenant->id)
            ->where('status', 'completed')
            ->where(fn ($query) => $query->where('payment_type', 'subscription')->orWhereNotNull('subscription_plan_id'))
            ->whereNotNull('period_starts_at')
            ->latest('period_starts_at')
            ->first();

        if ($lastCompletedPayment?->period_starts_at) {
            return $lastCompletedPayment->period_starts_at->copy()->startOfDay();
        }

        return ($tenant->billing_cycle === 'annual'
            ? $tenant->subscription_expires_at->copy()->subYear()
            : $tenant->subscription_expires_at->copy()->subMonth()
        )->startOfDay();
    }

    private function planKeys(): array
    {
        return ['flow_start', 'flow_scale', 'flow_core', 'flow_custom'];
    }

    private function authorizePlanForTenant($tenant, SubscriptionPlan $plan): void
    {
        if ($plan->key !== 'flow_custom') {
            return;
        }

        abort_unless(
            $this->tenantCanSeeCustomPlan($tenant),
            404
        );
    }

    private function tenantCanSeeCustomPlan($tenant): bool
    {
        return $tenant
            && $tenant->subscription_plan === 'flow_custom'
            && ($tenant->custom_monthly_price !== null || $tenant->custom_annual_price !== null);
    }
}
