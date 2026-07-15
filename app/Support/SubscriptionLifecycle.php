<?php

namespace App\Support;

use App\Models\Payment;
use App\Models\SubscriptionPlan;
use App\Models\Tenant;

class SubscriptionLifecycle
{
    public const TRIAL_DAYS = 7;
    public const DEFAULT_GRACE_DAYS = 5;

    public function refresh(Tenant $tenant): Tenant
    {
        $now = now();
        $status = $tenant->subscription_status ?: 'trialing';

        if (!$tenant->is_active) {
            return $tenant;
        }

        if ($status === 'active' && $tenant->subscription_expires_at && $tenant->subscription_expires_at->isPast()) {
            $tenant->forceFill(['subscription_status' => 'past_due'])->save();
            $status = 'past_due';
        }

        if ($status === 'trialing' && $tenant->trial_ends_at && $tenant->trial_ends_at->isPast()) {
            $tenant->forceFill([
                'subscription_status' => 'grace_period',
                'grace_ends_at' => $tenant->grace_ends_at ?: $tenant->trial_ends_at->copy()->addDays($tenant->grace_days ?: self::DEFAULT_GRACE_DAYS),
            ])->save();
            $status = 'grace_period';
        }

        if ($status === 'past_due') {
            $tenant->forceFill([
                'subscription_status' => 'grace_period',
                'grace_ends_at' => $tenant->grace_ends_at ?: $now->copy()->addDays($tenant->grace_days ?: self::DEFAULT_GRACE_DAYS),
            ])->save();
            $status = 'grace_period';
        }

        if ($status === 'grace_period' && $tenant->grace_ends_at && $tenant->grace_ends_at->isPast()) {
            $tenant->forceFill([
                'subscription_status' => 'suspended',
                'suspended_at' => $tenant->suspended_at ?: $now,
            ])->save();
        }

        return $tenant->refresh();
    }

    public function activateFromPayment(Tenant $tenant, SubscriptionPlan $plan, Payment $payment, string $cycle = 'monthly'): Tenant
    {
        $intent = data_get($payment->provider_payload, 'billing_intent');
        $renewsSamePlan = $tenant->subscription_plan === $plan->key && $tenant->subscription_expires_at && $tenant->subscription_expires_at->isFuture();
        $startsAt = $intent === 'renewal' && $renewsSamePlan ? $tenant->subscription_expires_at->copy() : now();
        $endsAt = $cycle === 'annual' ? $startsAt->copy()->addYear() : $startsAt->copy()->addMonth();

        $tenant->forceFill([
            'subscription_plan' => $plan->key,
            'subscription_status' => 'active',
            'billing_cycle' => $cycle,
            'subscription_expires_at' => $endsAt,
            'grace_ends_at' => null,
            'suspended_at' => null,
            'is_active' => true,
        ])->save();

        $payment->forceFill([
            'payment_type' => 'subscription',
            'status' => 'completed',
            'period_starts_at' => $startsAt->toDateString(),
            'period_ends_at' => $endsAt->toDateString(),
            'paid_at' => $payment->paid_at ?: now(),
        ])->save();

        return $tenant->refresh();
    }
}
